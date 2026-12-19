<?php

namespace App\Modules\Listing\Models;

use App\Models\User;
use App\Modules\Category\Models\Category;
use App\Modules\Conversation\Models\Conversation;
use App\Modules\Listing\Enums\ListingCondition;
use App\Modules\Listing\Enums\ListingStatus;
use App\Modules\Location\Models\Location;
use App\Modules\Report\Models\ListingReport;
use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'category_id',
    'location_id',
    'title',
    'slug',
    'description',
    'price_mmk',
    'condition',
    'status',
    'published_at',
    'sold_at',
])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price_mmk' => 'integer',
            'condition' => ListingCondition::class,
            'status' => ListingStatus::class,
            'published_at' => 'datetime',
            'sold_at' => 'datetime',
        ];
    }

    protected static function newFactory(): ListingFactory
    {
        return ListingFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return HasMany<ListingImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<ListingFavorite, $this>
     */
    public function favorites(): HasMany
    {
        return $this->hasMany(ListingFavorite::class);
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * @return HasMany<ListingReport, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(ListingReport::class);
    }

    /**
     * @param  Builder<Listing>  $query
     * @return Builder<Listing>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ListingStatus::Active);
    }

    /**
     * @param  Builder<Listing>  $query
     * @return Builder<Listing>
     */
    public function scopeFeed(Builder $query): Builder
    {
        return $query->active()->orderByDesc('published_at');
    }
}
