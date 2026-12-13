<?php

use App\Enums\PaymentSubmissionStatus;
use App\Enums\SubscriptionStatus;

it('keeps payment and subscription status vocabularies separate', function (): void {
    $paymentStatuses = array_map(
        fn (PaymentSubmissionStatus $status): string => $status->value,
        PaymentSubmissionStatus::cases(),
    );
    $subscriptionStatuses = array_map(
        fn (SubscriptionStatus $status): string => $status->value,
        SubscriptionStatus::cases(),
    );

    expect($paymentStatuses)->toBe(['pending_review', 'approved', 'rejected', 'withdrawn'])
        ->and($subscriptionStatuses)->toBe(['active', 'expired', 'suspended', 'cancelled'])
        ->and(array_intersect($paymentStatuses, $subscriptionStatuses))->toBe([]);
});
