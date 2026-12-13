<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramTrack extends Model
{
    use HasUuids;

    protected $table = 'tracks';

    protected $fillable = ['slug', 'name', 'availability', 'age_min', 'age_max', 'sort_order'];

    /** @return BelongsTo<Program, $this> */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /** @return HasMany<ProgramLevel, $this> */
    public function levels(): HasMany
    {
        return $this->hasMany(ProgramLevel::class, 'track_id');
    }
}
