<?php

namespace Modules\Admin\Enums;

enum RestrictionType: string
{
    case Warning = 'warning';
    case Restriction = 'restriction';
    case Suspension = 'suspension';
}
