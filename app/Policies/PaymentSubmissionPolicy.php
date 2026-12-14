<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\PaymentSubmission;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Authorization\StaffTotpGuard;

class PaymentSubmissionPolicy
{
    public function __construct(private readonly StaffTotpGuard $totpGuard) {}

    public function viewOwn(User $user, PaymentSubmission $payment): bool
    {
        if (! $this->totpGuard->mayUseAuthenticatedArea($user)
            || ! $user->hasAnyRole(RoleName::Member, RoleName::Guardian)) {
            return false;
        }

        if ($payment->user_id === $user->getKey()) {
            return true;
        }

        return $user->hasRole(RoleName::Guardian)
            && StudentProfile::query()
                ->where('guardian_user_id', $user->getKey())
                ->where('owner_user_id', $payment->user_id)
                ->exists();
    }

    public function viewReviewQueue(User $user): bool
    {
        return $this->totpGuard->mayUseAuthenticatedArea($user)
            && $user->hasAnyRole(RoleName::Admin, RoleName::Finance);
    }

    public function review(User $user, PaymentSubmission $payment): bool
    {
        return $this->totpGuard->mayUseAuthenticatedArea($user)
            && $user->hasRole(RoleName::Finance)
            && $payment->user_id !== $user->getKey();
    }

    public function override(User $user, PaymentSubmission $payment): bool
    {
        return $this->totpGuard->mayUseAuthenticatedArea($user)
            && $user->hasRole(RoleName::Admin)
            && $payment->user_id !== $user->getKey();
    }
}
