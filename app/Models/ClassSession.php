<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassSession extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['starts_at', 'ends_at'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'join_url' => 'encrypted',
        ];
    }

    /** @return BelongsTo<EducationGroup, $this> */
    public function group(): BelongsTo
    {
        return $this->belongsTo(EducationGroup::class, 'group_id');
    }
}
