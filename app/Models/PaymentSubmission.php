<?php

namespace App\Models;

use App\Enums\PaymentSubmissionStatus;
use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentSubmission extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = [
        'amount',
        'sender_name',
        'sender_phone',
        'transaction_reference',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentSubmissionStatus::class,
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
            'reviewed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    /** @return HasMany<PaymentProofFile, $this> */
    public function proofFiles(): HasMany
    {
        return $this->hasMany(PaymentProofFile::class);
    }
}
