<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Category\Models\Category;
use App\Modules\Listing\Enums\ListingCondition;
use App\Modules\Listing\Enums\ListingStatus;
use App\Modules\Listing\Models\Listing;
use App\Modules\Listing\Models\ListingImage;
use App\Modules\Location\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        if (Listing::query()->where('slug', 'like', 'demo-%')->exists()) {
            return;
        }

        $sellers = User::query()
            ->where('email', 'like', 'seller.%@secondmarket.test')
            ->orderBy('email')
            ->get();
        $categories = Category::query()->orderBy('id')->get();
        $cities = Location::query()->where('type', 'city')->orderBy('id')->get();

        $catalog = $this->catalog();

        foreach ($catalog as $index => $item) {
            $seller = $sellers[$index % $sellers->count()];
            $category = $categories->firstWhere('slug', $item['category']) ?? $categories[$index % $categories->count()];
            $city = $cities->firstWhere('slug', $item['city']) ?? $cities[$index % $cities->count()];
            $status = $item['status'];

            $listing = Listing::query()->create([
                'user_id' => $seller->id,
                'category_id' => $category->id,
                'location_id' => $city->id,
                'title' => $item['title'],
                'slug' => 'demo-'.Str::slug($item['title']).'-'.($index + 1),
                'description' => $item['description'],
                'price_mmk' => $item['price'],
                'condition' => $item['condition'],
                'status' => $status,
                'published_at' => in_array($status, [ListingStatus::Active, ListingStatus::Sold], true)
                    ? now()->subDays(($index % 18) + 1)
                    : null,
                'sold_at' => $status === ListingStatus::Sold ? now()->subDays($index % 4) : null,
            ]);

            $imageCount = ($index % 3) + 1;

            for ($image = 0; $image < $imageCount; $image++) {
                ListingImage::query()->create([
                    'listing_id' => $listing->id,
                    'path' => $image === 0 ? 'demo/listings/placeholder.svg' : 'demo/listings/placeholder-alt.svg',
                    'alt_text' => $item['title'],
                    'sort_order' => $image,
                    'is_primary' => $image === 0,
                ]);
            }
        }
    }

    /**
     * @return list<array{title: string, category: string, city: string, price: int, condition: ListingCondition, status: ListingStatus, description: string}>
     */
    private function catalog(): array
    {
        $rows = [
            ['iPhone 12 128GB', 'phones', 'yangon', 780000, ListingCondition::Good, ListingStatus::Active, 'Battery health 86%. Includes charger and a clear case. Meetup in Yangon preferred.'],
            ['Samsung Galaxy A54', 'phones', 'mandalay', 520000, ListingCondition::LikeNew, ListingStatus::Active, 'Used for six months. No scratches on the screen. Original box included.'],
            ['Redmi Note 12', 'phones', 'bago', 310000, ListingCondition::Good, ListingStatus::Sold, 'Sold locally in Bago. Kept for demo history.'],
            ['iPhone 11 for parts', 'phones', 'yangon', 180000, ListingCondition::ForParts, ListingStatus::Active, 'Screen works, back glass cracked. Sold as-is for repair.'],
            ['Dell Latitude 5420', 'laptops', 'yangon', 950000, ListingCondition::Good, ListingStatus::Active, 'i5, 16GB RAM, 512GB SSD. Suitable for office work and study.'],
            ['MacBook Air M1', 'laptops', 'mandalay', 1850000, ListingCondition::LikeNew, ListingStatus::Active, 'Light use, charger included. Keyboard and trackpad in excellent condition.'],
            ['Lenovo IdeaPad 3', 'laptops', 'taunggyi', 640000, ListingCondition::Fair, ListingStatus::PendingReview, 'Minor hinge wear. Submitted for moderation before publishing.'],
            ['HP Pavilion 15', 'laptops', 'naypyidaw', 720000, ListingCondition::Good, ListingStatus::Draft, 'Draft listing with photos still being prepared.'],
            ['iPad 9th generation', 'tablets', 'yangon', 690000, ListingCondition::Good, ListingStatus::Active, '64GB Wi-Fi model. Includes a folio case.'],
            ['Samsung Galaxy Tab A8', 'tablets', 'mawlamyine', 380000, ListingCondition::Good, ListingStatus::Active, 'Used by a student. Small mark on the rear cover.'],
            ['Anker power bank 20000mAh', 'accessories', 'yangon', 45000, ListingCondition::LikeNew, ListingStatus::Active, 'Charges phones quickly. Cable included.'],
            ['Sony WH-CH520 headphones', 'accessories', 'pathein', 85000, ListingCondition::Good, ListingStatus::Active, 'Bluetooth headphones with case. Battery lasts a full day.'],
            ['Men linen shirt, size L', 'mens-fashion', 'yangon', 18000, ListingCondition::Good, ListingStatus::Active, 'Light blue linen shirt. Washed and ready to wear.'],
            ['Men denim jacket', 'mens-fashion', 'mandalay', 35000, ListingCondition::Fair, ListingStatus::Active, 'Classic denim jacket with natural fading.'],
            ['Women cotton dress', 'womens-fashion', 'yangon', 22000, ListingCondition::LikeNew, ListingStatus::Active, 'Worn twice. Size M. No stains.'],
            ['Women office blouse', 'womens-fashion', 'naypyidaw', 15000, ListingCondition::Good, ListingStatus::Sold, 'Sold to a buyer in Naypyidaw.'],
            ['Nike running shoes, EU 42', 'shoes', 'yangon', 65000, ListingCondition::Good, ListingStatus::Active, 'Used for light jogging. Soles still have grip.'],
            ['Leather sandals, EU 39', 'shoes', 'bago', 20000, ListingCondition::Fair, ListingStatus::Active, 'Comfortable daily sandals. Minor wear on the straps.'],
            ['Canvas tote bag', 'bags', 'yangon', 12000, ListingCondition::LikeNew, ListingStatus::Active, 'Sturdy tote for market trips and commuting.'],
            ['Leather crossbody bag', 'bags', 'mandalay', 48000, ListingCondition::Good, ListingStatus::PendingReview, 'Waiting for moderation review before it appears in the feed.'],
            ['Teak coffee table', 'furniture', 'yangon', 145000, ListingCondition::Good, ListingStatus::Active, 'Solid teak table. Buyer collects from Bahan.'],
            ['Study desk and chair', 'furniture', 'mandalay', 90000, ListingCondition::Fair, ListingStatus::Active, 'Simple desk set for a student room.'],
            ['Wooden bookshelf', 'furniture', 'taunggyi', 70000, ListingCondition::Good, ListingStatus::Draft, 'Draft listing. Measurements will be added before publishing.'],
            ['Rice cooker 1.8L', 'home-appliances', 'yangon', 40000, ListingCondition::Good, ListingStatus::Active, 'Works well. Inner pot has light marks.'],
            ['Standing fan', 'home-appliances', 'pathein', 35000, ListingCondition::Good, ListingStatus::Active, 'Three-speed fan. Pickup in Pathein.'],
            ['Electric kettle', 'home-appliances', 'mawlamyine', 18000, ListingCondition::LikeNew, ListingStatus::Active, 'Used for a few months. No leaks.'],
            ['Toyota Probox 2008', 'cars', 'yangon', 18500000, ListingCondition::Fair, ListingStatus::Active, 'Daily driver. Documents ready for ownership transfer between buyer and seller.'],
            ['Suzuki Swift 2014', 'cars', 'mandalay', 24500000, ListingCondition::Good, ListingStatus::Active, 'Well maintained. Service records available on request.'],
            ['Honda Fit 2012', 'cars', 'naypyidaw', 19800000, ListingCondition::Good, ListingStatus::Sold, 'Sold after an in-person inspection.'],
            ['Honda Click 125', 'motorcycles', 'yangon', 1850000, ListingCondition::Good, ListingStatus::Active, 'Starts easily. Recent oil change.'],
            ['Yamaha Fino', 'motorcycles', 'bago', 1450000, ListingCondition::Fair, ListingStatus::Active, 'Good city bike. Some cosmetic scratches.'],
            ['Honda Wave 110', 'motorcycles', 'taunggyi', 980000, ListingCondition::Fair, ListingStatus::PendingReview, 'Submitted for review with ownership notes.'],
            ['Yonex badminton racket', 'sports-hobbies', 'yangon', 55000, ListingCondition::Good, ListingStatus::Active, 'Includes a cover. Strings are still usable.'],
            ['Football, size 5', 'sports-hobbies', 'mandalay', 15000, ListingCondition::Good, ListingStatus::Active, 'Used for weekend games. Holds air well.'],
            ['Acoustic guitar', 'sports-hobbies', 'yangon', 120000, ListingCondition::Fair, ListingStatus::Active, 'Beginner guitar with a soft case. One tuner is slightly loose.'],
            ['Yoga mat', 'sports-hobbies', 'naypyidaw', 12000, ListingCondition::LikeNew, ListingStatus::Active, 'Clean mat with a carry strap.'],
            ['English grammar workbook', 'books', 'yangon', 8000, ListingCondition::Good, ListingStatus::Active, 'Some pencil notes that can be erased.'],
            ['Myanmar history paperback', 'books', 'mandalay', 10000, ListingCondition::Good, ListingStatus::Active, 'Clean copy. Suitable for casual reading.'],
            ['Children picture book set', 'books', 'bago', 14000, ListingCondition::LikeNew, ListingStatus::Active, 'Five short picture books in good condition.'],
            ['University physics textbook', 'books', 'yangon', 18000, ListingCondition::Fair, ListingStatus::Sold, 'Sold to a first-year student.'],
            ['Baby stroller', 'baby-kids', 'yangon', 85000, ListingCondition::Good, ListingStatus::Active, 'Foldable stroller. Washed fabric and working brakes.'],
            ['Kids bicycle, 16 inch', 'baby-kids', 'mandalay', 60000, ListingCondition::Fair, ListingStatus::Active, 'Training wheels included. Pickup in Chanayethazan.'],
            ['Baby cot', 'baby-kids', 'mawlamyine', 75000, ListingCondition::Good, ListingStatus::Active, 'Wooden cot. Mattress not included.'],
            ['School backpack', 'baby-kids', 'pathein', 16000, ListingCondition::Good, ListingStatus::Draft, 'Draft listing for a lightly used backpack.'],
            ['Office chair', 'others', 'yangon', 45000, ListingCondition::Good, ListingStatus::Active, 'Adjustable chair with working wheels.'],
            ['Travel suitcase, medium', 'others', 'naypyidaw', 38000, ListingCondition::Good, ListingStatus::Active, 'Hard shell suitcase with a working zipper.'],
            ['Wall clock', 'others', 'taunggyi', 9000, ListingCondition::LikeNew, ListingStatus::Active, 'Quiet clock. Battery included.'],
            ['Tool kit', 'others', 'bago', 28000, ListingCondition::Good, ListingStatus::Active, 'Basic household tools in a plastic case.'],
            ['Desk lamp', 'others', 'yangon', 11000, ListingCondition::Good, ListingStatus::Active, 'LED lamp with adjustable neck.'],
            ['Bluetooth speaker', 'accessories', 'mandalay', 32000, ListingCondition::Good, ListingStatus::Active, 'Portable speaker. Charges over USB-C.'],
            ['Men formal trousers', 'mens-fashion', 'naypyidaw', 20000, ListingCondition::LikeNew, ListingStatus::Active, 'Dark grey trousers, waist 32.'],
            ['Women sandals, EU 38', 'shoes', 'mawlamyine', 17000, ListingCondition::Good, ListingStatus::Active, 'Everyday sandals with light wear.'],
            ['Microwave oven', 'home-appliances', 'yangon', 95000, ListingCondition::Good, ListingStatus::PendingReview, 'Waiting for moderation before publishing.'],
            ['Dining chairs, set of 4', 'furniture', 'mandalay', 110000, ListingCondition::Fair, ListingStatus::Active, 'Four matching chairs. Small marks on two seats.'],
            ['iPad mini 5', 'tablets', 'yangon', 540000, ListingCondition::Good, ListingStatus::Active, '64GB model with a protective case.'],
            ['Canon compact camera', 'accessories', 'taunggyi', 210000, ListingCondition::Fair, ListingStatus::Active, 'Powers on and takes photos. Battery and charger included.'],
        ];

        return array_values(array_map(fn (array $row): array => [
            'title' => $row[0],
            'category' => $row[1],
            'city' => $row[2],
            'price' => $row[3],
            'condition' => $row[4],
            'status' => $row[5],
            'description' => $row[6],
        ], $rows));
    }
}
