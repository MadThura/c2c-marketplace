<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Listing\Enums\ListingStatus;
use App\Modules\Listing\Models\Listing;
use App\Modules\Listing\Models\ListingFavorite;
use Illuminate\Database\Seeder;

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
