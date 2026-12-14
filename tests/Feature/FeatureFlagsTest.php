<?php

use App\Enums\FeatureFlagKey;
use App\Models\AuditEvent;
use App\Models\FeatureFlag;
use App\Models\Role;
use App\Models\User;
use App\Services\FeatureFlags\FeatureFlagService;
use Database\Seeders\FeatureFlagSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Route;

beforeEach(function (): void {
    $this->seed([
        RoleSeeder::class,
        FeatureFlagSeeder::class,
    ]);
});

it('keeps all deferred modules off by default and returns noindex pages', function (): void {
    $service = app(FeatureFlagService::class);

    foreach (FeatureFlagKey::cases() as $key) {
        expect($service->enabled($key))->toBeFalse();
    }

    $this->get('/homeschooling')
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee(__('messages.deferred_title'));
});

it('does not reach a flagged route handler while its flag is off', function (): void {
    $handlerReached = false;
    Route::get('/test/flagged-handler', function () use (&$handlerReached) {
        $handlerReached = true;

        return response('protected handler');
    })->middleware('feature-flag:homeschooling_next_year');

    $this->get('/test/flagged-handler')
        ->assertOk()
        ->assertSee(__('messages.deferred_title'))
        ->assertDontSee('protected handler');

    expect($handlerReached)->toBeFalse()
        ->and(app(FeatureFlagService::class)->enabled(FeatureFlagKey::HomeschoolingNextYear))->toBeFalse();
});

it('allows only an administrator to toggle a flag and clears its cache', function (): void {
    $admin = User::factory()->create();
    $adminRole = Role::query()->where('name', 'admin')->firstOrFail();
    $admin->roles()->attach($adminRole->getKey());
    $admin->forceFill(['two_factor_confirmed_at' => now()])->save();
    $this->actingAs($admin)->withSession([
        'staff_totp_verified_user_id' => (string) $admin->getKey(),
    ]);
    $service = app(FeatureFlagService::class);

    expect($service->enabled(FeatureFlagKey::HomeschoolingNextYear))->toBeFalse();

    $service->set(FeatureFlagKey::HomeschoolingNextYear, true, $admin, '127.0.0.1');

    expect($service->enabled(FeatureFlagKey::HomeschoolingNextYear))->toBeTrue()
        ->and(AuditEvent::query()->where('action', 'feature_flag.toggled')->count())->toBe(1)
        ->and(AuditEvent::query()->first()->new_values)->toBe(['enabled' => true]);

    $this->get('/homeschooling')->assertOk()->assertHeaderMissing('X-Robots-Tag');

    $service->set(FeatureFlagKey::HomeschoolingNextYear, false, $admin, '127.0.0.1');
    $transitions = AuditEvent::query()
        ->where('action', 'feature_flag.toggled')
        ->get()
        ->map(fn (AuditEvent $event): array => [$event->old_values, $event->new_values])
        ->all();

    expect($service->enabled(FeatureFlagKey::HomeschoolingNextYear))->toBeFalse()
        ->and($transitions)->toContain(
            [['enabled' => false], ['enabled' => true]],
            [['enabled' => true], ['enabled' => false]],
        );
});

it('blocks administrator feature-flag changes until staff TOTP is verified', function (): void {
    $admin = User::factory()->create();
    $adminRole = Role::query()->where('name', 'admin')->firstOrFail();
    $admin->roles()->attach($adminRole->getKey());

    expect(fn () => app(FeatureFlagService::class)->set(
        FeatureFlagKey::GeneralServices,
        true,
        $admin,
        '127.0.0.1',
    ))->toThrow(AuthorizationException::class);

    expect(FeatureFlag::query()->where('key', FeatureFlagKey::GeneralServices->value)->value('enabled'))->toBeFalse()
        ->and(AuditEvent::query()->where('action', 'feature_flag.toggled')->count())->toBe(0);
});

it('rejects flag changes from non-admin staff', function (): void {
    $finance = User::factory()->create();
    $financeRole = Role::query()->where('name', 'finance')->firstOrFail();
    $finance->roles()->attach($financeRole->getKey());

    app(FeatureFlagService::class)->set(
        FeatureFlagKey::GeneralServices,
        true,
        $finance,
        '127.0.0.1',
    );
})->throws(AuthorizationException::class);

it('blocks database updates and deletes to the audit log', function (): void {
    $event = AuditEvent::query()->create([
        'actor_type' => 'system',
        'action' => 'test.event',
    ]);

    expect(fn () => AuditEvent::query()->whereKey($event->getKey())->update(['action' => 'changed']))
        ->toThrow(QueryException::class);

    expect(fn () => AuditEvent::query()->whereKey($event->getKey())->delete())
        ->toThrow(QueryException::class);
});

it('sets security headers with nonce CSP and no unsafe script directives', function (): void {
    $response = $this->get('/');
    $policy = $response->headers->get('Content-Security-Policy');

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    expect($policy)
        ->toContain("script-src 'self' 'nonce-")
        ->not->toContain("'unsafe-eval'")
        ->not->toContain("'unsafe-inline'");
});

it('seeds only the three configured feature flags', function (): void {
    expect(FeatureFlag::query()->pluck('key')->sort()->values()->all())
        ->toBe(collect(FeatureFlagKey::cases())->map(fn (FeatureFlagKey $flag) => $flag->value)->sort()->values()->all());
});
