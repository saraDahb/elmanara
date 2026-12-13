<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramLevel extends Model
{
    use HasUuids;

    protected $table = 'levels';

    protected $fillable = ['slug', 'name', 'availability', 'age_min', 'age_max', 'sort_order'];

    /** @return BelongsTo<ProgramTrack, $this> */
    public function track(): BelongsTo
    {
        return $this->belongsTo(ProgramTrack::class, 'track_id');
    }

    /** @return HasMany<CurriculumItem, $this> */
    public function curriculumItems(): HasMany
    {
        return $this->hasMany(CurriculumItem::class, 'level_id');
    }
}
