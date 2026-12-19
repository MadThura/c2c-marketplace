<?php

namespace App\Modules\Listing\Models;

use App\Models\User;
use Database\Factories\ListingFavoriteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'listing_id'])]
class ListingFavorite extends Model
{
    /** @use HasFactory<ListingFavoriteFactory> */
    use HasFactory;

    protected static function newFactory(): ListingFavoriteFactory
    {
        return ListingFavoriteFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}
