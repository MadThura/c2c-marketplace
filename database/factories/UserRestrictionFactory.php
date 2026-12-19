<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Admin\Enums\RestrictionType;
use App\Modules\Admin\Models\UserRestriction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserRestriction>
 */
class UserRestrictionFactory extends Factory
{
    protected $model = UserRestriction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'admin_id' => User::factory()->admin(),
            'type' => RestrictionType::Restriction,
            'reason' => 'Repeated misleading listings',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(7),
            'lifted_at' => null,
        ];
    }
}
