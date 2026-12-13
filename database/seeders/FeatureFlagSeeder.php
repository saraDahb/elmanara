<?php

namespace Database\Seeders;

use App\Enums\FeatureFlagKey;
use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class FeatureFlagSeeder extends Seeder
{
    public function run(): void
    {
        foreach (FeatureFlagKey::cases() as $key) {
            $flag = FeatureFlag::query()->firstOrNew(['key' => $key->value]);
            $flag->forceFill(['key' => $key->value, 'enabled' => false])->save();
        }
    }
}
