<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Listings\Enums\ListingStatus;
use Modules\Listings\Models\Listing;
use Modules\Listings\Models\ListingFavorite;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $buyers = User::query()->where('email', 'like', 'buyer%@secondmarket.test')->orderBy('email')->get();
        $listings = Listing::query()->where('status', ListingStatus::Active)->orderBy('id')->get();

        if ($buyers->isEmpty() || $listings->isEmpty()) {
            return;
        }

        foreach ($buyers as $buyerIndex => $buyer) {
            foreach ([0, 3, 7] as $offset) {
                $listing = $listings[($buyerIndex + $offset) % $listings->count()];

                if ($listing->user_id === $buyer->id) {
                    continue;
                }

                ListingFavorite::query()->firstOrCreate([
                    'user_id' => $buyer->id,
                    'listing_id' => $listing->id,
                ]);
            }
        }
    }
}
