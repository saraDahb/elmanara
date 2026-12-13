<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['slug', 'name', 'description', 'price', 'stock'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
