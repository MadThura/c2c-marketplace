<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Admin\Enums\ModerationActionType;
use App\Modules\Admin\Models\ModerationAction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ModerationAction>
 */
class ModerationActionFactory extends Factory
{
    protected $model = ModerationAction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'admin_id' => User::factory()->admin(),
            'listing_id' => null,
            'user_id' => null,
            'listing_report_id' => null,
            'user_report_id' => null,
            'action' => ModerationActionType::WarnUser,
            'notes' => fake()->sentence(),
        ];
    }
}
