<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Finance = 'finance';
    case Instructor = 'instructor';
    case Staff = 'staff';
    case Guardian = 'guardian';
}
