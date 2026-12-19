<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Admin\Enums\ModerationActionType;
use Modules\Admin\Enums\RestrictionType;
use Modules\Admin\Models\ModerationAction;
use Modules\Admin\Models\UserRestriction;
use Modules\Listings\Enums\ListingStatus;
use Modules\Listings\Models\Listing;
use Modules\Reports\Enums\ReportReason;
use Modules\Reports\Enums\ReportStatus;
use Modules\Reports\Models\ListingReport;
use Modules\Reports\Models\UserReport;

class ModerationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@secondmarket.test')->first();
        $buyer = User::query()->where('email', 'buyer1@secondmarket.test')->first();
        $reporter = User::query()->where('email', 'buyer2@secondmarket.test')->first();
        $seller = User::query()->where('email', 'seller.unverified1@secondmarket.test')->first();
        $listing = Listing::query()->where('status', ListingStatus::Active)->orderBy('id')->first();
        $pending = Listing::query()->where('status', ListingStatus::PendingReview)->orderBy('id')->first();

        if (! $admin || ! $buyer || ! $reporter || ! $seller || ! $listing) {
            return;
        }

        $listingReport = ListingReport::query()->firstOrCreate(
            [
                'listing_id' => $listing->id,
                'reporter_id' => $buyer->id,
            ],
            [
                'reason' => ReportReason::Misleading,
                'details' => 'The photos do not match the described condition.',
                'status' => ReportStatus::Open,
            ],
        );

        $userReport = UserReport::query()->firstOrCreate(
            [
                'reported_user_id' => $seller->id,
                'reporter_id' => $reporter->id,
            ],
            [
                'reason' => ReportReason::Scam,
                'details' => 'The seller asked to move the conversation off the marketplace immediately.',
                'status' => ReportStatus::Reviewing,
            ],
        );

        if ($pending) {
            ModerationAction::query()->firstOrCreate(
                [
                    'admin_id' => $admin->id,
                    'listing_id' => $pending->id,
                    'action' => ModerationActionType::ApproveListing,
                ],
                [
                    'listing_report_id' => null,
                    'notes' => 'Demo review note. The pending listing remains pending until a later admin workflow publishes it.',
                ],
            );
        }

        ModerationAction::query()->firstOrCreate(
            [
                'admin_id' => $admin->id,
                'listing_report_id' => $listingReport->id,
                'action' => ModerationActionType::WarnUser,
            ],
            [
                'listing_id' => $listing->id,
                'user_id' => $listing->user_id,
                'notes' => 'Seller warned after a misleading listing report.',
            ],
        );

        ModerationAction::query()->firstOrCreate(
            [
                'admin_id' => $admin->id,
                'user_report_id' => $userReport->id,
                'action' => ModerationActionType::RestrictUser,
            ],
            [
                'user_id' => $seller->id,
                'notes' => 'Temporary restriction while the user report is reviewed.',
            ],
        );

        UserRestriction::query()->firstOrCreate(
            [
                'user_id' => $seller->id,
                'type' => RestrictionType::Restriction,
                'reason' => 'Open scam report under review',
            ],
            [
                'admin_id' => $admin->id,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(6),
                'lifted_at' => null,
            ],
        );
    }
}
