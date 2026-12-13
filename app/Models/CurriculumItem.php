<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumItem extends Model
{
    use HasUuids;

    protected $fillable = ['term', 'subject', 'content', 'sort_order'];

    /** @return BelongsTo<ProgramLevel, $this> */
    public function level(): BelongsTo
    {
        return $this->belongsTo(ProgramLevel::class, 'level_id');
    }
}
