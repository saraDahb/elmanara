<?php

use App\Enums\FeatureFlagKey;

return [
    'cache_seconds' => 300,
    'defaults' => [
        FeatureFlagKey::HomeschoolingNextYear->value => false,
        FeatureFlagKey::ReinforcementCourses->value => false,
        FeatureFlagKey::GeneralServices->value => false,
    ],
];
