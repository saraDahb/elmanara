<?php

namespace App\Services\Authorization;

use App\Enums\RoleName;
use App\Enums\UserPermission;
use App\Models\AuditEvent;
use App\Models\User;
use App\Models\UserPermissionGrant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ConsultationPermissionService
{
    public function grantReadPayload(User $actor, User $target, ?string $ipAddress): void
    {
        Gate::forUser($actor)->authorize('manage-consultation-permissions');

        if (! $target->hasRole(RoleName::Staff)) {
            throw new AuthorizationException('Consultation access may only be granted to designated clinic staff.');
        }

        DB::transaction(function () use ($actor, $target, $ipAddress): void {
            $grant = UserPermissionGrant::query()->firstOrCreate(
                [
                    'user_id' => $target->getKey(),
                    'permission' => UserPermission::ReadConsultationPayload->value,
                ],
                [
                    'granted_by' => $actor->getKey(),
                    'created_at' => now(),
                ],
            );

            if (! $grant->wasRecentlyCreated) {
                return;
            }

            AuditEvent::query()->create([
                'actor_id' => $actor->getKey(),
                'actor_type' => 'user',
                'action' => 'consultation.permission.granted',
                'subject_type' => 'user',
                'subject_id' => (string) $target->getKey(),
                'new_values' => ['permission' => UserPermission::ReadConsultationPayload->value],
                'ip_address' => $ipAddress,
            ]);
        });
    }

    public function revokeReadPayload(User $actor, User $target, ?string $ipAddress): void
    {
        Gate::forUser($actor)->authorize('manage-consultation-permissions');

        DB::transaction(function () use ($actor, $target, $ipAddress): void {
            $grant = UserPermissionGrant::query()
                ->where('user_id', $target->getKey())
                ->where('permission', UserPermission::ReadConsultationPayload->value)
                ->lockForUpdate()
                ->first();

            if ($grant === null) {
                return;
            }

            $grant->delete();

            AuditEvent::query()->create([
                'actor_id' => $actor->getKey(),
                'actor_type' => 'user',
                'action' => 'consultation.permission.revoked',
                'subject_type' => 'user',
                'subject_id' => (string) $target->getKey(),
                'old_values' => ['permission' => UserPermission::ReadConsultationPayload->value],
                'ip_address' => $ipAddress,
            ]);
        });
    }
}
