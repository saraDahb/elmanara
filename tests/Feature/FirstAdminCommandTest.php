<?php

use App\Enums\RoleName;
use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates the first administrator only from matching interactive credentials', function (): void {
    $this->artisan('admin:create-first')
        ->expectsQuestion('Administrator name', 'Initial Administrator')
        ->expectsQuestion('Administrator email', 'first-admin@example.test')
        ->expectsQuestion('Administrator password', 'long-interactive-passphrase')
        ->expectsQuestion('Confirm administrator password', 'long-interactive-passphrase')
        ->expectsOutputToContain('Staff access remains blocked until TOTP is enrolled and verified.')
        ->assertSuccessful();

    $user = User::query()->where('email', 'first-admin@example.test')->firstOrFail();

    expect($user->hasRole(RoleName::Admin))->toBeTrue()
        ->and(Hash::check('long-interactive-passphrase', $user->password))->toBeTrue()
        ->and($user->email_verified_at)->toBeNull()
        ->and($user->two_factor_confirmed_at)->toBeNull()
        ->and(AuditEvent::query()->where('action', 'admin.bootstrap.created')->count())->toBe(1);
});

it('does not create an administrator when password confirmation does not match', function (): void {
    $this->artisan('admin:create-first')
        ->expectsQuestion('Administrator name', 'Initial Administrator')
        ->expectsQuestion('Administrator email', 'first-admin@example.test')
        ->expectsQuestion('Administrator password', 'long-interactive-passphrase')
        ->expectsQuestion('Confirm administrator password', 'different-long-passphrase')
        ->expectsOutputToContain('Password confirmation does not match.')
        ->assertFailed();

    expect(User::query()->where('email', 'first-admin@example.test')->exists())->toBeFalse()
        ->and(AuditEvent::query()->where('action', 'admin.bootstrap.created')->count())->toBe(0);
});

it('refuses to create another first administrator', function (): void {
    $adminRole = Role::query()->create([
        'name' => RoleName::Admin->value,
        'display_name' => 'مدير النظام',
    ]);
    $admin = User::factory()->create();
    $admin->roles()->attach($adminRole->getKey());

    $this->artisan('admin:create-first')
        ->expectsOutputToContain('An administrator already exists.')
        ->assertFailed();

    expect(User::query()->count())->toBe(1);
});
