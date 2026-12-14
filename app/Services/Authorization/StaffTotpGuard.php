<?php

namespace App\Services\Authorization;

use App\Models\User;

class StaffTotpGuard
{
    public function verified(User $user): bool
    {
        if (! $user->hasStaffRole() || $user->two_factor_confirmed_at === null) {
            return false;
        }

        $verifiedUserId = app('session.store')->get('staff_totp_verified_user_id');

        return is_string($verifiedUserId)
            && hash_equals((string) $user->getKey(), $verifiedUserId);
    }

    public function mayUseAuthenticatedArea(User $user): bool
    {
        return ! $user->hasStaffRole() || $this->verified($user);
    }
}
