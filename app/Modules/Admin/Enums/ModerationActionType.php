<?php

namespace App\Modules\Admin\Enums;

enum ModerationActionType: string
{
    case ApproveListing = 'approve_listing';
    case RejectListing = 'reject_listing';
    case RemoveListing = 'remove_listing';
    case WarnUser = 'warn_user';
    case RestrictUser = 'restrict_user';
    case SuspendUser = 'suspend_user';
    case DismissReport = 'dismiss_report';
}
