<?php

namespace App\Enums;

enum ContentAvailability: string
{
    case Active = 'active';
    case Upcoming = 'upcoming';
    case Hidden = 'hidden';
}
