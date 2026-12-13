<?php

namespace App\Enums;

enum FeatureFlagKey: string
{
    case HomeschoolingNextYear = 'homeschooling_next_year';
    case ReinforcementCourses = 'reinforcement_courses';
    case GeneralServices = 'general_services';
}
