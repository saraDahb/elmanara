<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Enums\UserPermission;
use App\Models\Concerns\HasUuidAndPublicId;
use App\Support\EmailBlindIndex;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasUuidAndPublicId;
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            $user->setAttribute('email_hash', EmailBlindIndex::make((string) $user->email));
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /** @return BelongsToMany<Role, $this> */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasRole(RoleName|string $role): bool
    {
        return $this->roles()->where('name', $role instanceof RoleName ? $role->value : $role)->exists();
    }

    public function hasAnyRole(RoleName ...$roles): bool
    {
        return $this->roles()->whereIn('name', array_map(
            static fn (RoleName $role): string => $role->value,
            $roles,
        ))->exists();
    }

    public function hasStaffRole(): bool
    {
        return $this->hasAnyRole(...RoleName::staffTypes());
    }

    public function hasPermission(UserPermission $permission): bool
    {
        return UserPermissionGrant::query()
            ->where('user_id', $this->getKey())
            ->where('permission', $permission->value)
            ->exists();
    }

    /** @return HasMany<UserPermissionGrant, $this> */
    public function permissions(): HasMany
    {
        return $this->hasMany(UserPermissionGrant::class);
    }
}
