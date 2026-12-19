<?php

namespace App\Modules\Admin\Models;

use App\Models\User;
use App\Modules\Admin\Enums\RestrictionType;
use Database\Factories\UserRestrictionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'admin_id', 'type', 'reason', 'starts_at', 'ends_at', 'lifted_at'])]
class UserRestriction extends Model
{
    /** @use HasFactory<UserRestrictionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => RestrictionType::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'lifted_at' => 'datetime',
        ];
    }

    protected static function newFactory(): UserRestrictionFactory
    {
        return UserRestrictionFactory::new();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * @param  Builder<UserRestriction>  $query
     * @return Builder<UserRestriction>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->whereNull('lifted_at')
            ->where('starts_at', '<=', now())
            ->where(function (Builder $query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            });
    }
}
