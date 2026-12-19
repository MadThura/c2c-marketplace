<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Listing\Models\Listing;
use App\Modules\Listing\Models\ListingFavorite;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingFavorite>
 */
class ListingFavoriteFactory extends Factory
{
    protected $model = ListingFavorite::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'listing_id' => Listing::factory()->active(),
        ];
    }
}
