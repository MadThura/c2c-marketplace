<?php

namespace App\Modules\User\Enums;

enum UserRole: string
{
    case User = 'user';
    case Admin = 'admin';
}
