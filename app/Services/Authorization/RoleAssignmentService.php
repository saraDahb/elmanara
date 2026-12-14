<?php

namespace App\Services\Authorization;

use App\Enums\RoleName;
use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RoleAssignmentService
{
    public function assign(User $actor, User $target, RoleName $roleName, ?string $ipAddress): void
    {
        Gate::forUser($actor)->authorize('manage-roles');

        DB::transaction(function () use ($actor, $target, $roleName, $ipAddress): void {
            $role = Role::query()->where('name', $roleName->value)->firstOrFail();

            if ($target->roles()->whereKey($role->getKey())->exists()) {
                return;
            }

            $target->roles()->attach($role->getKey());

            AuditEvent::query()->create([
                'actor_id' => $actor->getKey(),
                'actor_type' => 'user',
                'action' => 'user.role.assigned',
                'subject_type' => 'user',
                'subject_id' => (string) $target->getKey(),
                'new_values' => ['role' => $roleName->value],
                'ip_address' => $ipAddress,
            ]);
        });
    }

    public function revoke(User $actor, User $target, RoleName $roleName, ?string $ipAddress): void
    {
        Gate::forUser($actor)->authorize('manage-roles');

        DB::transaction(function () use ($actor, $target, $roleName, $ipAddress): void {
            $role = Role::query()->where('name', $roleName->value)->firstOrFail();

            if (! $target->roles()->whereKey($role->getKey())->exists()) {
                return;
            }

            if ($roleName === RoleName::Admin
                && User::query()
                    ->whereHas('roles', fn ($query) => $query->where('name', RoleName::Admin->value))
                    ->count() <= 1) {
                throw new AuthorizationException('The last administrator role cannot be revoked.');
            }

            $target->roles()->detach($role->getKey());

            AuditEvent::query()->create([
                'actor_id' => $actor->getKey(),
                'actor_type' => 'user',
                'action' => 'user.role.revoked',
                'subject_type' => 'user',
                'subject_id' => (string) $target->getKey(),
                'old_values' => ['role' => $roleName->value],
                'ip_address' => $ipAddress,
            ]);
        });
    }
}
