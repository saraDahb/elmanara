<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\EducationGroup;
use App\Models\User;
use App\Services\Authorization\StaffTotpGuard;

class EducationGroupPolicy
{
    public function __construct(private readonly StaffTotpGuard $totpGuard) {}

    public function view(User $user, EducationGroup $group): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($user)) {
            return false;
        }

        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        if ($user->hasRole(RoleName::Instructor)
            && $group->instructors()->whereKey($user->getKey())->exists()) {
            return true;
        }

        return $group->memberships()
            ->whereHas('studentProfile', function ($query) use ($user): void {
                $query->where(function ($profileQuery) use ($user): void {
                    $learner = $user->hasAnyRole(RoleName::Member, RoleName::Student);
                    $guardian = $user->hasRole(RoleName::Guardian);

                    if ($learner && $guardian) {
                        $profileQuery->where('owner_user_id', $user->getKey())
                            ->orWhere('guardian_user_id', $user->getKey());
                    } elseif ($learner) {
                        $profileQuery->where('owner_user_id', $user->getKey());
                    } elseif ($guardian) {
                        $profileQuery->where('guardian_user_id', $user->getKey());
                    }
                });
            })
            ->exists();
    }

    public function manage(User $user, EducationGroup $group): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($user)) {
            return false;
        }

        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        return $user->hasRole(RoleName::Instructor)
            && $group->instructors()->whereKey($user->getKey())->exists();
    }
}
