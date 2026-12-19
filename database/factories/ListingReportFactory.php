<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Listing\Models\Listing;
use App\Modules\Report\Enums\ReportReason;
use App\Modules\Report\Enums\ReportStatus;
use App\Modules\Report\Models\ListingReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingReport>
 */
class ListingReportFactory extends Factory
{
    protected $model = ListingReport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory()->active(),
            'reporter_id' => User::factory(),
            'reason' => ReportReason::Misleading,
            'details' => fake()->sentence(),
            'status' => ReportStatus::Open,
        ];
    }
}
