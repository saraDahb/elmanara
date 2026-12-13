<?php

namespace App\Services\FeatureFlags;

use App\Enums\FeatureFlagKey;
use App\Models\AuditEvent;
use App\Models\FeatureFlag;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeatureFlagService
{
    public function enabled(FeatureFlagKey|string $key): bool
    {
        $flag = $this->resolveKey($key);
        $cacheKey = $this->cacheKey($flag);

        return Cache::remember(
            $cacheKey,
            now()->addSeconds((int) config('feature_flags.cache_seconds', 300)),
            fn (): bool => (bool) (FeatureFlag::query()->where('key', $flag->value)->value('enabled')
                ?? config("feature_flags.defaults.{$flag->value}", false)),
        );
    }

    public function set(FeatureFlagKey $key, bool $enabled, User $actor, ?string $ipAddress): void
    {
        if (! $actor->hasRole('admin')) {
            throw new AuthorizationException('Only administrators may change feature flags.');
        }

        $changed = DB::transaction(function () use ($key, $enabled, $actor, $ipAddress): bool {
            $record = FeatureFlag::query()->where('key', $key->value)->lockForUpdate()->first();
            $oldValue = $record === null
                ? (bool) config("feature_flags.defaults.{$key->value}", false)
                : $record->enabled;

            if ($oldValue === $enabled) {
                return false;
            }

            $record ??= new FeatureFlag;
            $record->forceFill(['key' => $key->value, 'enabled' => $enabled])->save();

            AuditEvent::query()->create([
                'actor_id' => $actor->getKey(),
                'actor_type' => 'user',
                'action' => 'feature_flag.toggled',
                'subject_type' => 'feature_flag',
                'subject_id' => $key->value,
                'old_values' => ['enabled' => $oldValue],
                'new_values' => ['enabled' => $enabled],
                'ip_address' => $ipAddress,
            ]);

            return true;
        });

        if ($changed) {
            Cache::forget($this->cacheKey($key));
        }
    }

    private function resolveKey(FeatureFlagKey|string $key): FeatureFlagKey
    {
        if ($key instanceof FeatureFlagKey) {
            return $key;
        }

        return FeatureFlagKey::tryFrom($key)
            ?? throw new InvalidArgumentException("Unknown feature flag [{$key}].");
    }

    private function cacheKey(FeatureFlagKey $key): string
    {
        return "feature-flag:{$key->value}";
    }
}
