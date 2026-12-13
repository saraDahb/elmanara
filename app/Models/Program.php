<?php

namespace App\Models;

use App\Models\Concerns\HasUuidAndPublicId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasUuidAndPublicId;

    protected $fillable = ['slug', 'name', 'description', 'availability', 'age_min', 'age_max'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** @return HasMany<ProgramTrack, $this> */
    public function tracks(): HasMany
    {
        return $this->hasMany(ProgramTrack::class);
    }

    /** @return HasMany<Plan, $this> */
    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class);
    }
}
