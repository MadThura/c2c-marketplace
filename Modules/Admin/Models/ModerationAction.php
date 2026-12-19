<?php

namespace Modules\Admin\Models;

use App\Models\User;
use Database\Factories\ModerationActionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Enums\ModerationActionType;
use Modules\Listings\Models\Listing;
use Modules\Reports\Models\ListingReport;
use Modules\Reports\Models\UserReport;

#[Fillable([
    'admin_id',
    'listing_id',
    'user_id',
    'listing_report_id',
    'user_report_id',
    'action',
    'notes',
])]
class ModerationAction extends Model
{
    /** @use HasFactory<ModerationActionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'action' => ModerationActionType::class,
        ];
    }

    protected static function newFactory(): ModerationActionFactory
    {
        return ModerationActionFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * @return BelongsTo<Listing, $this>
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<ListingReport, $this>
     */
    public function listingReport(): BelongsTo
    {
        return $this->belongsTo(ListingReport::class);
    }

    /**
     * @return BelongsTo<UserReport, $this>
     */
    public function userReport(): BelongsTo
    {
        return $this->belongsTo(UserReport::class);
    }
}
