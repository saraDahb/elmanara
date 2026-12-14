<?php

namespace App\Providers;

use App\Enums\RoleName;
use App\Models\ConsultationRequest;
use App\Models\EducationGroup;
use App\Models\PaymentSubmission;
use App\Models\StudentProfile;
use App\Models\User;
use App\Policies\ConsultationRequestPolicy;
use App\Policies\EducationGroupPolicy;
use App\Policies\PaymentSubmissionPolicy;
use App\Policies\StudentProfilePolicy;
use App\Policies\UserPolicy;
use App\Services\Authorization\StaffTotpGuard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());

        Gate::policy(StudentProfile::class, StudentProfilePolicy::class);
        Gate::policy(EducationGroup::class, EducationGroupPolicy::class);
        Gate::policy(PaymentSubmission::class, PaymentSubmissionPolicy::class);
        Gate::policy(ConsultationRequest::class, ConsultationRequestPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Gate::define('manage-roles', function (User $user): bool {
            return $user->hasRole(RoleName::Admin)
                && app(StaffTotpGuard::class)->verified($user);
        });

        Gate::define('manage-feature-flags', function (User $user): bool {
            return $user->hasRole(RoleName::Admin)
                && app(StaffTotpGuard::class)->verified($user);
        });

        Gate::define('manage-consultation-permissions', function (User $user): bool {
            return $user->hasRole(RoleName::Admin)
                && app(StaffTotpGuard::class)->verified($user);
        });

        Gate::define('submit-own-payment', function (User $user): bool {
            return app(StaffTotpGuard::class)->mayUseAuthenticatedArea($user)
                && $user->hasAnyRole(RoleName::Member, RoleName::Guardian);
        });

        Gate::define('view-payment-review-queue', function (User $user): bool {
            return app(PaymentSubmissionPolicy::class)->viewReviewQueue($user);
        });
    }
}
