<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\User;
use App\Services\Authorization\StaffTotpGuard;

class UserPolicy
{
    public function __construct(private readonly StaffTotpGuard $totpGuard) {}

    public function view(User $actor, User $target): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($actor)) {
            return false;
        }

        return $actor->is($target) || $actor->hasRole(RoleName::Admin);
    }

    public function update(User $actor, User $target): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($actor)) {
            return false;
        }

        return $actor->is($target) || $actor->hasRole(RoleName::Admin);
    }
}
