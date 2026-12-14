<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Enums\UserPermission;
use App\Models\ConsultationRequest;
use App\Models\User;
use App\Services\Authorization\StaffTotpGuard;

class ConsultationRequestPolicy
{
    public function __construct(private readonly StaffTotpGuard $totpGuard) {}

    public function viewStatus(User $user, ConsultationRequest $consultation): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($user)) {
            return false;
        }

        if ($user->hasRole(RoleName::Member) && $consultation->user_id === $user->getKey()) {
            return true;
        }

        return $user->hasRole(RoleName::Guardian)
            && $consultation->studentProfile()
                ->where('guardian_user_id', $user->getKey())
                ->exists();
    }

    public function readPayload(User $user, ConsultationRequest $consultation): bool
    {
        return $this->totpGuard->mayUseAuthenticatedArea($user)
            && $user->hasRole(RoleName::Staff)
            && $user->hasPermission(UserPermission::ReadConsultationPayload);
    }
}
