<?php

namespace App\Modules\User\Models;

use App\Models\User;
use App\Modules\Identity\Enums\VerificationStatus;
use App\Modules\Location\Models\Location;
use Database\Factories\UserProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'location_id',
    'display_name',
    'bio',
    'avatar_path',
    'verification_status',
    'phone_verified_at',
])]
class UserProfile extends Model
{
    /** @use HasFactory<UserProfileFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'verification_status' => VerificationStatus::class,
            'phone_verified_at' => 'datetime',
        ];
    }

    protected static function newFactory(): UserProfileFactory
    {
        return UserProfileFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
