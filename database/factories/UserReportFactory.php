<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Reports\Enums\ReportReason;
use Modules\Reports\Enums\ReportStatus;
use Modules\Reports\Models\UserReport;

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
