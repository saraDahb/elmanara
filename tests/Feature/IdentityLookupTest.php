<?php

use App\Models\StudentCode;
use App\Models\User;
use App\Support\EmailBlindIndex;
use App\Support\StudentCodeLookup;

it('computes the email blind index as HMAC-SHA256 using the configured server key', function (): void {
    $key = str_repeat('e', 32);
    config(['identity.email_lookup_hmac_key' => $key]);
    $normalizedEmail = mb_strtolower(Normalizer::normalize(trim(' User@Example.com '), Normalizer::FORM_C), 'UTF-8');

    expect(EmailBlindIndex::make(' User@Example.com '))
        ->toBe(hash_hmac('sha256', $normalizedEmail, $key));
});

it('looks up unrevoked student codes by their keyed HMAC only', function (): void {
    $emailKey = str_repeat('e', 32);
    $studentCodeKey = str_repeat('s', 32);
    config([
        'identity.email_lookup_hmac_key' => $emailKey,
        'identity.student_code_hmac_key' => $studentCodeKey,
    ]);

    $code = 'high-entropy-test-code';
    $lookup = app(StudentCodeLookup::class);
    $user = User::factory()->create();
    $studentCode = StudentCode::query()->forceCreate([
        'user_id' => $user->getKey(),
        'code_hmac' => hash_hmac('sha256', $code, $studentCodeKey),
        'pin_hash' => password_hash('246810', PASSWORD_ARGON2ID),
        'last_three' => 'ode',
    ]);

    expect($lookup->hash($code))->toBe(hash_hmac('sha256', $code, $studentCodeKey))
        ->and($lookup->findActive($code)?->is($studentCode))->toBeTrue();

    $studentCode->forceFill(['revoked_at' => now()])->save();

    expect($lookup->findActive($code))->toBeNull();
});

it('ignores role, status, and email verification mass-assignment fields', function (): void {
    config(['identity.email_lookup_hmac_key' => str_repeat('e', 32)]);
    $user = User::factory()->create();
    $originalVerification = $user->email_verified_at;
    $strictMassAssignment = User::preventsSilentlyDiscardingAttributes();
    User::preventSilentlyDiscardingAttributes(false);

    try {
        $user->fill([
            'role' => 'admin',
            'status' => 'suspended',
            'email_verified_at' => now(),
        ])->save();
    } finally {
        User::preventSilentlyDiscardingAttributes($strictMassAssignment);
    }

    $user->refresh();

    expect($user->getAttribute('role'))->toBeNull()
        ->and($user->getAttribute('status'))->toBeNull()
        ->and($user->email_verified_at)->toEqual($originalVerification)
        ->and($user->hasRole('admin'))->toBeFalse();
});
