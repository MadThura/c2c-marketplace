<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Identity\Enums\IdentityDocumentType;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\Identity\Models\IdentityVerificationRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IdentityVerificationRecord>
 */
class IdentityVerificationRecordFactory extends Factory
{
    protected $model = IdentityVerificationRecord::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'document_type' => IdentityDocumentType::Nrc,
            'document_path' => 'identity-documents/demo/nrc-placeholder.svg',
            'status' => VerificationStatus::Pending,
            'submitted_at' => now(),
            'reviewed_at' => null,
            'reviewed_by' => null,
            'rejection_reason' => null,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VerificationStatus::Verified,
            'reviewed_at' => now(),
        ]);
    }
}
