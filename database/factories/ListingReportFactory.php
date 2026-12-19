<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Listings\Models\Listing;
use Modules\Reports\Enums\ReportReason;
use Modules\Reports\Enums\ReportStatus;
use Modules\Reports\Models\ListingReport;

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
