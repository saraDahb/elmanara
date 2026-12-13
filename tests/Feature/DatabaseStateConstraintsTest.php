<?php

use App\Models\Plan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

it('rejects payment, subscription, and registration states outside their database vocabularies', function (): void {
    $user = User::factory()->create();
    $program = Program::query()->forceCreate([
        'slug' => 'constraint-test',
        'name' => 'Constraint test',
    ]);
    $plan = Plan::query()->forceCreate([
        'program_id' => $program->getKey(),
        'name' => 'Constraint test plan',
    ]);

    $registrationId = (string) Str::uuid();
    DB::table('registration_requests')->insert([
        'id' => $registrationId,
        'public_id' => (string) Str::ulid(),
        'user_id' => $user->getKey(),
        'flow' => 'children',
        'status' => 'pending',
        'submission_data' => '{}',
    ]);

    $paymentId = (string) Str::uuid();
    DB::table('payment_submissions')->insert([
        'id' => $paymentId,
        'public_id' => (string) Str::ulid(),
        'user_id' => $user->getKey(),
        'purpose' => 'plan',
        'amount' => '1.00',
        'sender_name' => 'Test',
        'sender_phone' => '0000000000',
        'transaction_reference' => (string) Str::uuid(),
        'transaction_date' => now()->toDateString(),
        'status' => 'pending_review',
    ]);

    $subscriptionId = (string) Str::uuid();
    DB::table('subscriptions')->insert([
        'id' => $subscriptionId,
        'public_id' => (string) Str::ulid(),
        'user_id' => $user->getKey(),
        'plan_id' => $plan->getKey(),
        'status' => 'active',
        'starts_at' => now(),
        'ends_at' => now()->addMonth(),
    ]);

    expect(fn () => DB::table('registration_requests')->where('id', $registrationId)->update(['status' => 'active']))
        ->toThrow(QueryException::class)
        ->and(fn () => DB::table('payment_submissions')->where('id', $paymentId)->update(['status' => 'expired']))
        ->toThrow(QueryException::class)
        ->and(fn () => DB::table('subscriptions')->where('id', $subscriptionId)->update(['status' => 'approved']))
        ->toThrow(QueryException::class);

    if (DB::getDriverName() === 'mysql') {
        expect(DB::table('information_schema.check_constraints')
            ->where('constraint_schema', DB::getDatabaseName())
            ->whereIn('constraint_name', [
                'registration_requests_status_valid',
                'payment_submissions_status_valid',
                'subscriptions_status_valid',
            ])
            ->count())->toBe(3);
    }
});
