<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;

class ConsultationRequest extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['service', 'sensitive_payload'];

    protected function casts(): array
    {
        return ['sensitive_payload' => 'encrypted'];
    }
}
