<?php

namespace Database\Factories;

use App\Modules\Conversation\Models\Message;
use App\Modules\Conversation\Models\MessageAttachment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MessageAttachment>
 */
class MessageAttachmentFactory extends Factory
{
    protected $model = MessageAttachment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'message_id' => Message::factory(),
            'path' => 'demo/listings/placeholder.svg',
            'original_name' => 'placeholder.svg',
            'mime_type' => 'image/svg+xml',
            'size_bytes' => 512,
        ];
    }
}
