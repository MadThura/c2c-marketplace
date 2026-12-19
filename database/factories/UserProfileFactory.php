<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\User\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserProfile>
 */
class UserProfileFactory extends Factory
{
    protected $model = UserProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'location_id' => null,
            'display_name' => fake()->name(),
            'bio' => fake()->optional()->sentence(),
            'avatar_path' => null,
            'verification_status' => VerificationStatus::Unverified,
            'phone_verified_at' => null,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Verified,
            'phone_verified_at' => now(),
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Unverified,
            'phone_verified_at' => null,
        ]);
    }
}
