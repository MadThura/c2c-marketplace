<?php

namespace App\Modules\Listing\Enums;

enum ListingStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Active = 'active';
    case Sold = 'sold';
    case Rejected = 'rejected';
    case Archived = 'archived';
}
