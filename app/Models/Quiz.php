<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['title', 'available_from', 'available_until'];

    protected function casts(): array
    {
        return [
            'available_from' => 'datetime',
            'available_until' => 'datetime',
        ];
    }
}
