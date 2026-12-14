<?php

use App\Enums\RoleName;
use App\Enums\UserPermission;
use App\Models\AuditEvent;
use App\Models\ConsultationRequest;
use App\Models\EducationGroup;
use App\Models\GroupMembership;
use App\Models\PaymentSubmission;
use App\Models\Program;
use App\Models\ProgramLevel;
use App\Models\ProgramTrack;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserPermissionGrant;
use App\Services\Authorization\ConsultationPermissionService;
use App\Services\Authorization\RoleAssignmentService;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

it('denies access to profiles outside owner, guardian, and assigned-instructor scope', function (): void {
    $assignRole = function (User $user, RoleName $role): void {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();
        $user->roles()->attach($roleModel->getKey());
    };

    $member = User::factory()->create();
    $assignRole($member, RoleName::Member);
    $ownProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => $member->getKey(),
        'first_name' => 'Member',
    ]);

    $guardian = User::factory()->create();
    $assignRole($guardian, RoleName::Guardian);
    $linkedProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => User::factory()->create()->getKey(),
        'guardian_user_id' => $guardian->getKey(),
        'first_name' => 'Linked child',
    ]);
    $unrelatedProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => User::factory()->create()->getKey(),
        'first_name' => 'Unrelated child',
    ]);

    $instructor = User::factory()->create();
    $assignRole($instructor, RoleName::Instructor);
    $program = Program::query()->create(['slug' => 'authorization-test', 'name' => 'Test']);
    $track = ProgramTrack::query()->forceCreate([
        'program_id' => $program->getKey(),
        'slug' => 'authorization-test',
        'name' => 'Test',
    ]);
    $level = ProgramLevel::query()->forceCreate([
        'track_id' => $track->getKey(),
        'slug' => 'authorization-test',
        'name' => 'Test',
    ]);
    $group = EducationGroup::query()->forceCreate([
        'level_id' => $level->getKey(),
        'name' => 'Assigned group',
    ]);
    $group->instructors()->attach($instructor->getKey());
    GroupMembership::query()->forceCreate([
        'student_profile_id' => $linkedProfile->getKey(),
        'group_id' => $group->getKey(),
        'status' => 'active',
    ]);
    $instructor->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($instructor)->withSession([
        'staff_totp_verified_user_id' => (string) $instructor->getKey(),
    ]);
    expect(Gate::forUser($member)->allows('view', $ownProfile))->toBeTrue()
        ->and(Gate::forUser($member)->allows('view', $linkedProfile))->toBeFalse()
        ->and(Gate::forUser($guardian)->allows('view', $linkedProfile))->toBeTrue()
        ->and(Gate::forUser($guardian)->allows('view', $unrelatedProfile))->toBeFalse()
        ->and(Gate::forUser($instructor)->allows('view', $linkedProfile))->toBeTrue()
        ->and(Gate::forUser($instructor)->allows('view', $unrelatedProfile))->toBeFalse()
        ->and(Gate::forUser(User::factory()->create())->allows('view', $ownProfile))->toBeFalse()
        ->and(Gate::allows('view', $ownProfile))->toBeFalse();
});

it('limits account access to the account owner or an administrator with verified TOTP', function (): void {
    $memberRole = Role::query()->where('name', RoleName::Member->value)->firstOrFail();
    $member = User::factory()->create();
    $member->roles()->attach($memberRole->getKey());
    $other = User::factory()->create();

    expect(Gate::forUser($member)->allows('view', $member))->toBeTrue()
        ->and(Gate::forUser($member)->allows('update', $member))->toBeTrue()
        ->and(Gate::forUser($member)->allows('view', $other))->toBeFalse()
        ->and(Gate::forUser($member)->allows('update', $other))->toBeFalse();

    $adminRole = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();
    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->getKey());

    expect(Gate::forUser($admin)->allows('view', $other))->toBeFalse();

    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->withSession(['staff_totp_verified_user_id' => (string) $admin->getKey()]);

    expect(Gate::forUser($admin)->allows('view', $other))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('update', $other))->toBeTrue();
});

it('allows guardians to reset only a linked child PIN after recent password confirmation', function (): void {
    $guardianRole = Role::query()->where('name', RoleName::Guardian->value)->firstOrFail();
    $guardian = User::factory()->create();
    $guardian->roles()->attach($guardianRole->getKey());
    $otherGuardian = User::factory()->create();
    $otherGuardian->roles()->attach($guardianRole->getKey());
    $linkedProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => User::factory()->create()->getKey(),
        'guardian_user_id' => $guardian->getKey(),
        'first_name' => 'Linked child',
    ]);
    $unrelatedProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => User::factory()->create()->getKey(),
        'guardian_user_id' => $otherGuardian->getKey(),
        'first_name' => 'Unrelated child',
    ]);

    expect(Gate::forUser($guardian)->allows('resetPin', $linkedProfile))->toBeFalse()
        ->and(Gate::forUser($guardian)->allows('resetPin', $unrelatedProfile))->toBeFalse();

    $this->withSession(['auth.password_confirmed_at' => now()->timestamp]);

    expect(Gate::forUser($guardian)->allows('resetPin', $linkedProfile))->toBeTrue()
        ->and(Gate::forUser($guardian)->allows('resetPin', $unrelatedProfile))->toBeFalse()
        ->and(Gate::forUser($otherGuardian)->allows('resetPin', $linkedProfile))->toBeFalse();

    $adminRole = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();
    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->getKey());

    expect(Gate::forUser($admin)->allows('manageCredentials', $linkedProfile))->toBeFalse();

    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->withSession(['staff_totp_verified_user_id' => (string) $admin->getKey()]);

    expect(Gate::forUser($admin)->allows('manageCredentials', $linkedProfile))->toBeTrue();
});

it('restricts group access to assigned instructors, enrolled learners, and linked guardians', function (): void {
    $assignRole = function (User $user, RoleName $role): void {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();
        $user->roles()->attach($roleModel->getKey());
    };
    $program = Program::query()->create(['slug' => 'group-access-test', 'name' => 'Test']);
    $track = ProgramTrack::query()->forceCreate([
        'program_id' => $program->getKey(),
        'slug' => 'group-access-test',
        'name' => 'Test',
    ]);
    $level = ProgramLevel::query()->forceCreate([
        'track_id' => $track->getKey(),
        'slug' => 'group-access-test',
        'name' => 'Test',
    ]);
    $group = EducationGroup::query()->forceCreate([
        'level_id' => $level->getKey(),
        'name' => 'Learning group',
    ]);
    $otherGroup = EducationGroup::query()->forceCreate([
        'level_id' => $level->getKey(),
        'name' => 'Other group',
    ]);

    $instructor = User::factory()->create();
    $assignRole($instructor, RoleName::Instructor);
    $group->instructors()->attach($instructor->getKey());
    $instructor->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($instructor)->withSession([
        'staff_totp_verified_user_id' => (string) $instructor->getKey(),
    ]);

    $student = User::factory()->create();
    $assignRole($student, RoleName::Student);
    $studentProfile = StudentProfile::query()->forceCreate([
        'owner_user_id' => $student->getKey(),
        'first_name' => 'Student',
    ]);
    GroupMembership::query()->forceCreate([
        'student_profile_id' => $studentProfile->getKey(),
        'group_id' => $group->getKey(),
        'status' => 'active',
    ]);

    $guardian = User::factory()->create();
    $assignRole($guardian, RoleName::Guardian);
    $studentProfile->forceFill(['guardian_user_id' => $guardian->getKey()])->save();

    $finance = User::factory()->create();
    $assignRole($finance, RoleName::Finance);

    expect(Gate::forUser($instructor)->allows('manage', $group))->toBeTrue()
        ->and(Gate::forUser($instructor)->allows('manage', $otherGroup))->toBeFalse()
        ->and(Gate::forUser($student)->allows('view', $group))->toBeTrue()
        ->and(Gate::forUser($student)->allows('view', $otherGroup))->toBeFalse()
        ->and(Gate::forUser($guardian)->allows('view', $group))->toBeTrue()
        ->and(Gate::forUser($finance)->allows('view', $group))->toBeFalse();
});

it('limits payment viewing and review while preventing self-approval and self-override', function (): void {
    $assignRole = function (User $user, RoleName $role): void {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();
        $user->roles()->attach($roleModel->getKey());
    };
    $makePayment = function (User $payer): PaymentSubmission {
        return PaymentSubmission::query()->forceCreate([
            'user_id' => $payer->getKey(),
            'purpose' => 'plan',
            'amount' => 10,
            'sender_name' => 'Test',
            'sender_phone' => '0000000000',
            'transaction_reference' => (string) Str::uuid(),
            'transaction_date' => now()->toDateString(),
        ]);
    };

    $member = User::factory()->create();
    $assignRole($member, RoleName::Member);
    $ownPayment = $makePayment($member);
    $otherPayment = $makePayment(User::factory()->create());

    $guardian = User::factory()->create();
    $assignRole($guardian, RoleName::Guardian);
    $linkedChild = User::factory()->create();
    StudentProfile::query()->forceCreate([
        'owner_user_id' => $linkedChild->getKey(),
        'guardian_user_id' => $guardian->getKey(),
        'first_name' => 'Linked child',
    ]);
    $linkedChildPayment = $makePayment($linkedChild);
    $unlinkedChildPayment = $makePayment(User::factory()->create());

    $finance = User::factory()->create();
    $assignRole($finance, RoleName::Finance);
    $financePayment = $makePayment($finance);
    $finance->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($finance)->withSession([
        'staff_totp_verified_user_id' => (string) $finance->getKey(),
    ]);

    $admin = User::factory()->create();
    $assignRole($admin, RoleName::Admin);
    $adminPayment = $makePayment($admin);
    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();

    $student = User::factory()->create();
    $assignRole($student, RoleName::Student);

    $this->withSession(['staff_totp_verified_user_id' => (string) $finance->getKey()]);
    expect(Gate::forUser($member)->allows('viewOwn', $ownPayment))->toBeTrue()
        ->and(Gate::forUser($member)->allows('viewOwn', $otherPayment))->toBeFalse()
        ->and(Gate::forUser($guardian)->allows('viewOwn', $linkedChildPayment))->toBeTrue()
        ->and(Gate::forUser($guardian)->allows('viewOwn', $unlinkedChildPayment))->toBeFalse()
        ->and(Gate::forUser($student)->allows('viewOwn', $ownPayment))->toBeFalse()
        ->and(Gate::forUser($finance)->allows('view-payment-review-queue'))->toBeTrue()
        ->and(Gate::forUser($member)->allows('view-payment-review-queue'))->toBeFalse()
        ->and(Gate::forUser($finance)->allows('review', $financePayment))->toBeFalse()
        ->and(Gate::forUser($finance)->allows('review', $otherPayment))->toBeTrue();

    $this->withSession(['staff_totp_verified_user_id' => (string) $admin->getKey()]);
    expect(Gate::forUser($admin)->allows('override', $adminPayment))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('override', $otherPayment))->toBeTrue();
});

it('limits consultation status to owners and linked guardians and payloads to permitted clinic staff', function (): void {
    $assignRole = function (User $user, RoleName $role): void {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();
        $user->roles()->attach($roleModel->getKey());
    };
    $member = User::factory()->create();
    $assignRole($member, RoleName::Member);
    $consultation = ConsultationRequest::query()->forceCreate([
        'user_id' => $member->getKey(),
        'service' => 'clinic',
        'sensitive_payload' => 'private content',
    ]);
    $otherConsultation = ConsultationRequest::query()->forceCreate([
        'user_id' => User::factory()->create()->getKey(),
        'service' => 'clinic',
        'sensitive_payload' => 'private content',
    ]);

    $guardian = User::factory()->create();
    $assignRole($guardian, RoleName::Guardian);
    $child = StudentProfile::query()->forceCreate([
        'owner_user_id' => User::factory()->create()->getKey(),
        'guardian_user_id' => $guardian->getKey(),
        'first_name' => 'Child',
    ]);
    $childConsultation = ConsultationRequest::query()->forceCreate([
        'user_id' => $guardian->getKey(),
        'student_profile_id' => $child->getKey(),
        'service' => 'clinic',
        'sensitive_payload' => 'private child content',
    ]);

    $student = User::factory()->create();
    $assignRole($student, RoleName::Student);
    $staff = User::factory()->create();
    $assignRole($staff, RoleName::Staff);
    $permission = UserPermissionGrant::query()->create([
        'user_id' => $staff->getKey(),
        'permission' => UserPermission::ReadConsultationPayload,
        'created_at' => now(),
    ]);

    expect(Gate::forUser($member)->allows('viewStatus', $consultation))->toBeTrue()
        ->and(Gate::forUser($member)->allows('viewStatus', $otherConsultation))->toBeFalse()
        ->and(Gate::forUser($guardian)->allows('viewStatus', $childConsultation))->toBeTrue()
        ->and(Gate::forUser($guardian)->allows('viewStatus', $otherConsultation))->toBeFalse()
        ->and(Gate::forUser($student)->allows('viewStatus', $consultation))->toBeFalse()
        ->and(Gate::forUser($staff)->allows('readPayload', $consultation))->toBeFalse();

    $staff->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($staff)->withSession([
        'staff_totp_verified_user_id' => (string) $staff->getKey(),
    ]);

    expect(Gate::forUser($staff)->allows('readPayload', $consultation))->toBeTrue()
        ->and(Gate::forUser($staff)->allows('readPayload', $otherConsultation))->toBeTrue();

    $admin = User::factory()->create();
    $assignRole($admin, RoleName::Admin);
    $admin->permissions()->create([
        'permission' => UserPermission::ReadConsultationPayload,
        'created_at' => now(),
    ]);
    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->withSession(['staff_totp_verified_user_id' => (string) $admin->getKey()]);

    expect(Gate::forUser($admin)->allows('readPayload', $consultation))->toBeFalse()
        ->and($permission->exists)->toBeTrue();
});

it('requires TOTP for privileged role assignment and audits role changes', function (): void {
    $admin = User::factory()->create();
    $adminRole = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();
    $admin->roles()->attach($adminRole->getKey());
    $target = User::factory()->create();
    $service = app(RoleAssignmentService::class);

    expect(fn () => $service->assign($admin, $target, RoleName::Member, null))
        ->toThrow(AuthorizationException::class);

    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($admin)->withSession([
        'staff_totp_verified_user_id' => (string) $admin->getKey(),
    ]);
    $service->assign($admin, $target, RoleName::Member, '127.0.0.1');

    expect($target->fresh()->hasRole(RoleName::Member))->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'user.role.assigned')->count())->toBe(1);

    $service->revoke($admin, $target, RoleName::Member, '127.0.0.1');

    expect($target->fresh()->hasRole(RoleName::Member))->toBeFalse()
        ->and(AuditEvent::query()->where('action', 'user.role.revoked')->count())->toBe(1);
});

it('requires TOTP for audited clinic-permission grants and limits grants to staff accounts', function (): void {
    $admin = User::factory()->create();
    $adminRole = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();
    $admin->roles()->attach($adminRole->getKey());
    $clinicStaff = User::factory()->create();
    $staffRole = Role::query()->where('name', RoleName::Staff->value)->firstOrFail();
    $clinicStaff->roles()->attach($staffRole->getKey());
    $member = User::factory()->create();
    $service = app(ConsultationPermissionService::class);

    expect(fn () => $service->grantReadPayload($admin, $clinicStaff, null))
        ->toThrow(AuthorizationException::class);

    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($admin)->withSession([
        'staff_totp_verified_user_id' => (string) $admin->getKey(),
    ]);

    expect(fn () => $service->grantReadPayload($admin, $member, null))
        ->toThrow(AuthorizationException::class);

    $service->grantReadPayload($admin, $clinicStaff, '127.0.0.1');
    $service->revokeReadPayload($admin, $clinicStaff, '127.0.0.1');

    expect($clinicStaff->fresh()->hasPermission(UserPermission::ReadConsultationPayload))->toBeFalse()
        ->and(AuditEvent::query()->where('action', 'consultation.permission.granted')->count())->toBe(1)
        ->and(AuditEvent::query()->where('action', 'consultation.permission.revoked')->count())->toBe(1);
});

it('blocks staff and mixed-role accounts from privileged routes until TOTP verification exists', function (): void {
    Route::middleware(['auth', 'staff.totp', 'can:manage-roles'])
        ->get('/test/privileged-area', fn () => response('privileged'))
        ->name('test.privileged');

    foreach ([RoleName::Admin, RoleName::Finance, RoleName::Instructor, RoleName::Staff] as $roleName) {
        $user = User::factory()->create();
        $role = Role::query()->where('name', $roleName->value)->firstOrFail();
        $user->roles()->attach($role->getKey());
        $user->forceFill(['two_factor_confirmed_at' => now()])->save();

        if ($roleName === RoleName::Staff) {
            $user->roles()->attach(Role::query()->where('name', RoleName::Member->value)->firstOrFail()->getKey());
            $user->roles()->attach(Role::query()->where('name', RoleName::Guardian->value)->firstOrFail()->getKey());
        }

        $this->actingAs($user)->get('/test/privileged-area')->assertForbidden();
    }

    $member = User::factory()->create();
    $member->roles()->attach(Role::query()->where('name', RoleName::Member->value)->firstOrFail()->getKey());
    $this->actingAs($member)->get('/test/privileged-area')->assertForbidden();

    $this->get('/test/privileged-area')->assertForbidden();
});
