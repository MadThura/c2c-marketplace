<?php

namespace Modules\Users\Enums;

enum UserRole: string
{
    case User = 'user';
    case Admin = 'admin';
}
