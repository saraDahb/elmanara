<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin = 'admin';
    case Finance = 'finance';
    case Instructor = 'instructor';
    case Staff = 'staff';
    case Member = 'member';
    case Guardian = 'guardian';
    case Student = 'student';

    /** @return list<self> */
    public static function staffTypes(): array
    {
        return [self::Admin, self::Finance, self::Instructor, self::Staff];
    }
}
