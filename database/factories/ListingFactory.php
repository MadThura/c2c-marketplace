<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Category\Models\Category;
use App\Modules\Listing\Enums\ListingCondition;
use App\Modules\Listing\Enums\ListingStatus;
use App\Modules\Listing\Models\Listing;
use App\Modules\Location\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    protected $model = Listing::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'title' => Str::title(rtrim($title, '.')),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraph(),
            'price_mmk' => fake()->numberBetween(15_000, 2_500_000),
            'condition' => fake()->randomElement(ListingCondition::cases()),
            'status' => ListingStatus::Draft,
            'published_at' => null,
            'sold_at' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Draft,
            'published_at' => null,
            'sold_at' => null,
        ]);
    }

    public function pendingModeration(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::PendingReview,
            'published_at' => null,
            'sold_at' => null,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Active,
            'published_at' => now()->subDays(fake()->numberBetween(0, 20)),
            'sold_at' => null,
        ]);
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Sold,
            'published_at' => now()->subDays(fake()->numberBetween(5, 30)),
            'sold_at' => now()->subDays(fake()->numberBetween(0, 4)),
        ]);
    }
}
