<?php

namespace App\Modules\Identity\Enums;

enum IdentityDocumentType: string
{
    case Nrc = 'nrc';
    case Passport = 'passport';
}
