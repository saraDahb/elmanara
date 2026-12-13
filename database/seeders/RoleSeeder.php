<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Lang;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RoleName::cases() as $roleName) {
            Role::query()->firstOrCreate(
                ['name' => $roleName->value],
                ['display_name' => Lang::get("roles.{$roleName->value}", [], 'ar')],
            );
        }
    }
}
