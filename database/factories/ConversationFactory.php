<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Conversations\Models\Conversation;
use Modules\Listings\Models\Listing;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory()->active(),
            'buyer_id' => User::factory(),
            'seller_id' => User::factory(),
            'last_message_at' => now(),
        ];
    }
}
