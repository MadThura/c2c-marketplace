<?php

namespace App\Modules\Report\Enums;

enum ReportReason: string
{
    case ProhibitedItem = 'prohibited_item';
    case Misleading = 'misleading';
    case Spam = 'spam';
    case Harassment = 'harassment';
    case Scam = 'scam';
    case Other = 'other';
}
