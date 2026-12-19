<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Listings\Models\Listing;
use Modules\Listings\Models\ListingImage;

/**
 * @extends Factory<ListingImage>
 */
class ListingImageFactory extends Factory
{
    protected $model = ListingImage::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'path' => 'demo/listings/placeholder.svg',
            'alt_text' => 'Demo listing image',
            'sort_order' => 0,
            'is_primary' => true,
        ];
    }
}
