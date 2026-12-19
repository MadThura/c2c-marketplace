<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Conversation\Models\Conversation;
use App\Modules\Conversation\Models\Message;
use App\Modules\Listing\Enums\ListingStatus;
use App\Modules\Listing\Models\Listing;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $buyers = User::query()->where('email', 'like', 'buyer%@secondmarket.test')->orderBy('email')->get();
        $listings = Listing::query()
            ->where('status', ListingStatus::Active)
            ->orderBy('id')
            ->limit(12)
            ->get();

        $threads = [
            ['Is this still available?', 'Yes, it is still available. You can inspect it this weekend.'],
            ['ဈေးလျှော့လို့ ရမလား။', 'A little negotiation is possible if you collect it yourself.'],
            ['Can we meet in Yangon tomorrow?', 'မနက်ဖြန် ညနေပိုင်း ဆုံလို့ ရပါတယ်။'],
            ['Does it include the charger?', 'Yes, the charger is included.'],
            ['ပစ္စည်းအခြေအနေ ဘယ်လိုရှိလဲ။', 'It is in good used condition, with normal signs of use.'],
            ['Where can I see it?', 'We can meet near the city centre. I will share the landmark after you confirm.'],
        ];

        foreach ($listings as $index => $listing) {
            $buyer = $buyers[$index % $buyers->count()];

            if ($buyer->id === $listing->user_id) {
                continue;
            }

            $conversation = Conversation::query()->firstOrCreate(
                [
                    'listing_id' => $listing->id,
                    'buyer_id' => $buyer->id,
                ],
                [
                    'seller_id' => $listing->user_id,
                    'last_message_at' => now()->subHours($index + 1),
                ],
            );

            if ($conversation->messages()->exists()) {
                continue;
            }

            [$buyerMessage, $sellerMessage] = $threads[$index % count($threads)];
            $startedAt = now()->subHours($index + 3);

            Message::query()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyer->id,
                'body' => $buyerMessage,
                'read_at' => $startedAt->copy()->addMinutes(20),
                'created_at' => $startedAt,
                'updated_at' => $startedAt,
            ]);

            Message::query()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => $listing->user_id,
                'body' => $sellerMessage,
                'read_at' => $index % 2 === 0 ? null : $startedAt->copy()->addHour(),
                'created_at' => $startedAt->copy()->addMinutes(40),
                'updated_at' => $startedAt->copy()->addMinutes(40),
            ]);

            $conversation->update(['last_message_at' => $startedAt->copy()->addMinutes(40)]);
        }
    }
}
