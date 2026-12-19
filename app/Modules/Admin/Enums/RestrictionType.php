<?php

namespace App\Modules\Admin\Enums;

enum RestrictionType: string
{
    case Warning = 'warning';
    case Restriction = 'restriction';
    case Suspension = 'suspension';
}
