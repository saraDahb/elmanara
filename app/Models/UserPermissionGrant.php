<?php

namespace App\Models;

use App\Enums\UserPermission;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermissionGrant extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['user_id', 'permission', 'granted_by', 'created_at'];

    protected function casts(): array
    {
        return [
            'permission' => UserPermission::class,
            'created_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
