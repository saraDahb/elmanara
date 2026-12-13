<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['title', 'instructions', 'due_at'];

    protected function casts(): array
    {
        return ['due_at' => 'datetime'];
    }
}
