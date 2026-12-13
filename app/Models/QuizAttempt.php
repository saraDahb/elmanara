<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['answers'];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'score' => 'decimal:2',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }
}
