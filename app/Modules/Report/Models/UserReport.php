<?php

namespace App\Modules\Report\Models;

use App\Models\User;
use App\Modules\Admin\Models\ModerationAction;
use App\Modules\Report\Enums\ReportReason;
use App\Modules\Report\Enums\ReportStatus;
use Database\Factories\UserReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['reported_user_id', 'reporter_id', 'reason', 'details', 'status'])]
class UserReport extends Model
{
    /** @use HasFactory<UserReportFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'reason' => ReportReason::class,
            'status' => ReportStatus::class,
        ];
    }

    protected static function newFactory(): UserReportFactory
    {
        return UserReportFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * @return HasMany<ModerationAction, $this>
     */
    public function moderationActions(): HasMany
    {
        return $this->hasMany(ModerationAction::class);
    }
}
