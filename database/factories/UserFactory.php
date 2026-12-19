<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\User\Enums\UserRole;
use App\Modules\User\Models\UserProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => null,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::User,
            'remember_token' => Str::random(10),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
        ]);
    }

    public function verifiedSeller(): static
    {
        return $this->afterCreating(function (User $user): void {
            UserProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $user->name,
                    'verification_status' => VerificationStatus::Verified,
                    'phone_verified_at' => now(),
                ],
            );
        });
    }

    public function unverifiedSeller(): static
    {
        return $this->afterCreating(function (User $user): void {
            UserProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $user->name,
                    'verification_status' => VerificationStatus::Unverified,
                    'phone_verified_at' => null,
                ],
            );
        });
    }

    public function withTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => encrypt('secret'),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
            'two_factor_confirmed_at' => now(),
        ]);
    }
}
