<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Modules\Conversations\Models\Conversation;
use Modules\Listings\Enums\ListingStatus;
use Modules\Listings\Models\Listing;
use Modules\Listings\Models\ListingFavorite;

test('users table includes marketplace and two-factor columns', function () {
    expect(Schema::hasColumns('users', [
        'phone',
        'role',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ]))->toBeTrue();
});

test('marketplace tables exist after migration', function () {
    foreach ([
        'locations',
        'user_profiles',
        'phone_verification_records',
        'identity_verification_records',
        'categories',
        'listings',
        'listing_images',
        'listing_favorites',
        'conversations',
        'messages',
        'message_attachments',
        'listing_reports',
        'user_reports',
        'moderation_actions',
        'user_restrictions',
    ] as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }
});

test('demo seed creates the expected marketplace records', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('email', 'admin@secondmarket.test')->exists())->toBeTrue()
        ->and(User::query()->where('email', 'like', 'seller.verified%@secondmarket.test')->count())->toBe(5)
        ->and(User::query()->where('email', 'like', 'seller.unverified%@secondmarket.test')->count())->toBe(5)
        ->and(User::query()->where('email', 'like', 'buyer%@secondmarket.test')->count())->toBe(10)
        ->and(Listing::query()->count())->toBeGreaterThanOrEqual(50)
        ->and(Listing::query()->where('status', ListingStatus::Active)->count())->toBeGreaterThan(0)
        ->and(ListingFavorite::query()->count())->toBeGreaterThan(0)
        ->and(Conversation::query()->count())->toBeGreaterThan(0);

    $listing = Listing::query()->with(['seller', 'category', 'location', 'images'])->first();

    expect($listing)->not->toBeNull()
        ->and($listing->seller)->not->toBeNull()
        ->and($listing->category)->not->toBeNull()
        ->and($listing->location)->not->toBeNull()
        ->and($listing->images)->not->toBeEmpty();
});

test('a buyer cannot favorite the same listing twice', function () {
    $buyer = User::factory()->create();
    $listing = Listing::factory()->active()->create();

    ListingFavorite::factory()->create([
        'user_id' => $buyer->id,
        'listing_id' => $listing->id,
    ]);

    ListingFavorite::factory()->create([
        'user_id' => $buyer->id,
        'listing_id' => $listing->id,
    ]);
})->throws(QueryException::class);
