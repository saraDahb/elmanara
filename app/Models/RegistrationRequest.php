<?php

namespace App\Models;

use App\Enums\RegistrationFlow;
use App\Enums\RegistrationRequestStatus;
use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationRequest extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['flow', 'submission_data'];

    protected function casts(): array
    {
        return [
            'flow' => RegistrationFlow::class,
            'status' => RegistrationRequestStatus::class,
            'submission_data' => 'encrypted',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
