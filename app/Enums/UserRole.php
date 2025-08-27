<?php

namespace App\Enums;

enum UserRole: string
{
    case superadmin = 'superadmin';
    case admin      = 'admin';
    case operator   = 'operator';
    case customer   = 'customer';
}
