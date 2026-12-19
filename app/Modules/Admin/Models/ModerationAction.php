<?php

namespace App\Modules\Admin\Models;

use App\Models\User;
use App\Modules\Admin\Enums\ModerationActionType;
use App\Modules\Listing\Models\Listing;
use App\Modules\Report\Models\ListingReport;
use App\Modules\Report\Models\UserReport;
use Database\Factories\ModerationActionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
