<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Report\Enums\ReportReason;
use App\Modules\Report\Enums\ReportStatus;
use App\Modules\Report\Models\UserReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserReport>
 */
class UserReportFactory extends Factory
{
    protected $model = UserReport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reported_user_id' => User::factory(),
            'reporter_id' => User::factory(),
            'reason' => ReportReason::Harassment,
            'details' => fake()->sentence(),
            'status' => ReportStatus::Open,
        ];
    }
}
