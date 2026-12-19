<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\Identity\Models\PhoneVerificationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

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
