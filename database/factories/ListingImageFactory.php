<?php

namespace Database\Factories;

use App\Modules\Listing\Models\Listing;
use App\Modules\Listing\Models\ListingImage;
use Illuminate\Database\Eloquent\Factories\Factory;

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
