<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Admin\Enums\RestrictionType;
use Modules\Admin\Models\UserRestriction;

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
