<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Conversation\Models\Conversation;
use App\Modules\Listing\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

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
