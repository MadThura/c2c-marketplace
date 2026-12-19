<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Identity\Enums\VerificationStatus;
use Modules\Identity\Models\PhoneVerificationRecord;

/**
 * @extends Factory<PhoneVerificationRecord>
 */
class PhoneVerificationRecordFactory extends Factory
{
    protected $model = PhoneVerificationRecord::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'phone' => '09'.fake()->unique()->numerify('#########'),
            'status' => VerificationStatus::Pending,
            'verified_at' => null,
            'reviewed_by' => null,
            'notes' => null,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VerificationStatus::Verified,
            'verified_at' => now(),
        ]);
    }
}
