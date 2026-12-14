<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Authorization\RecentPasswordConfirmation;
use App\Services\Authorization\StaffTotpGuard;

class StudentProfilePolicy
{
    public function __construct(
        private readonly StaffTotpGuard $totpGuard,
        private readonly RecentPasswordConfirmation $passwordConfirmation,
    ) {}

    public function view(User $user, StudentProfile $profile): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($user)) {
            return false;
        }

        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        if ($profile->owner_user_id === $user->getKey()
            && $user->hasAnyRole(RoleName::Member, RoleName::Student)) {
            return true;
        }

        if ($profile->guardian_user_id === $user->getKey() && $user->hasRole(RoleName::Guardian)) {
            return true;
        }

        return $user->hasRole(RoleName::Instructor)
            && $profile->memberships()
                ->whereHas('group.instructors', fn ($query) => $query->whereKey($user->getKey()))
                ->exists();
    }

    public function manageCredentials(User $user, StudentProfile $profile): bool
    {
        return $user->hasRole(RoleName::Admin)
            && $this->totpGuard->verified($user);
    }

    public function resetPin(User $user, StudentProfile $profile): bool
    {
        if ($this->manageCredentials($user, $profile)) {
            return true;
        }

        return $user->hasRole(RoleName::Guardian)
            && $profile->guardian_user_id === $user->getKey()
            && $this->totpGuard->mayUseAuthenticatedArea($user)
            && $this->passwordConfirmation->confirmed();
    }
}
