<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Identity\Enums\IdentityDocumentType;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\Identity\Models\IdentityVerificationRecord;
use App\Modules\Identity\Models\PhoneVerificationRecord;
use App\Modules\Location\Models\Location;
use App\Modules\User\Enums\UserRole;
use App\Modules\User\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'password';

    public function run(): void
    {
        $cities = Location::query()->where('type', 'city')->orderBy('id')->get();

        $this->upsertUser(
            name: 'Second Market Admin',
            email: 'admin@secondmarket.test',
            phone: '09100000001',
            role: UserRole::Admin,
            city: $cities[0],
            verified: true,
        );

        $verifiedSellers = [
            ['Aung Min Thu', 'seller.verified1@secondmarket.test', '09200000001'],
            ['Su Myat Noe', 'seller.verified2@secondmarket.test', '09200000002'],
            ['Kyaw Zin Htet', 'seller.verified3@secondmarket.test', '09200000003'],
            ['Hnin Ei Phyu', 'seller.verified4@secondmarket.test', '09200000004'],
            ['Min Khant Ko', 'seller.verified5@secondmarket.test', '09200000005'],
        ];

        foreach ($verifiedSellers as $index => [$name, $email, $phone]) {
            $this->upsertUser($name, $email, $phone, UserRole::User, $cities[$index % $cities->count()], true);
        }

        $unverifiedSellers = [
            ['Thiri Aung', 'seller.unverified1@secondmarket.test', '09300000001'],
            ['Zaw Lin Oo', 'seller.unverified2@secondmarket.test', '09300000002'],
            ['May Thu Zar', 'seller.unverified3@secondmarket.test', '09300000003'],
            ['Hein Htet Aung', 'seller.unverified4@secondmarket.test', '09300000004'],
            ['Nandar Hlaing', 'seller.unverified5@secondmarket.test', '09300000005'],
        ];

        foreach ($unverifiedSellers as $index => [$name, $email, $phone]) {
            $this->upsertUser($name, $email, $phone, UserRole::User, $cities[$index % $cities->count()], false);
        }

        $buyers = [
            ['Phyo Wai Aung', 'buyer1@secondmarket.test', '09400000001'],
            ['Ei Mon Kyaw', 'buyer2@secondmarket.test', '09400000002'],
            ['Kaung Myat Thu', 'buyer3@secondmarket.test', '09400000003'],
            ['Shwe Yi Win', 'buyer4@secondmarket.test', '09400000004'],
            ['Nyein Chan Aung', 'buyer5@secondmarket.test', '09400000005'],
            ['Hsu Myat Chel', 'buyer6@secondmarket.test', '09400000006'],
            ['Ye Yint Aung', 'buyer7@secondmarket.test', '09400000007'],
            ['Moe Moe Lwin', 'buyer8@secondmarket.test', '09400000008'],
            ['Sithu Aung', 'buyer9@secondmarket.test', '09400000009'],
            ['Pwint Phyu Sin', 'buyer10@secondmarket.test', '09400000010'],
        ];

        foreach ($buyers as $index => [$name, $email, $phone]) {
            $this->upsertUser($name, $email, $phone, UserRole::User, $cities[$index % $cities->count()], $index < 4);
        }
    }

    private function upsertUser(
        string $name,
        string $email,
        string $phone,
        UserRole $role,
        Location $city,
        bool $verified,
    ): void {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'phone' => $phone,
                'email_verified_at' => now(),
                'password' => Hash::make(self::DEMO_PASSWORD),
                'role' => $role,
            ],
        );

        UserProfile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'location_id' => $city->id,
                'display_name' => $name,
                'bio' => $role === UserRole::Admin
                    ? 'Marketplace administrator for local development.'
                    : 'Buying and selling second-hand goods in Myanmar.',
                'avatar_path' => null,
                'verification_status' => $verified ? VerificationStatus::Verified : VerificationStatus::Unverified,
                'phone_verified_at' => $verified ? now() : null,
            ],
        );

        PhoneVerificationRecord::query()->updateOrCreate(
            ['user_id' => $user->id, 'phone' => $phone],
            [
                'status' => $verified ? VerificationStatus::Verified : VerificationStatus::Pending,
                'verified_at' => $verified ? now() : null,
                'reviewed_by' => null,
                'notes' => $verified
                    ? 'Demo phone marked verified without OTP.'
                    : 'Demo phone recorded and awaiting verification.',
            ],
        );

        if ($verified && $role !== UserRole::Admin) {
            IdentityVerificationRecord::query()->updateOrCreate(
                ['user_id' => $user->id, 'document_type' => IdentityDocumentType::Nrc],
                [
                    'document_path' => 'demo/identity/nrc-placeholder.svg',
                    'status' => VerificationStatus::Verified,
                    'submitted_at' => now()->subDays(3),
                    'reviewed_at' => now()->subDay(),
                    'reviewed_by' => User::query()->where('email', 'admin@secondmarket.test')->value('id'),
                    'rejection_reason' => null,
                ],
            );
        }
    }
}
