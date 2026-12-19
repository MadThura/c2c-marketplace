<?php

namespace App\Models;

use App\Modules\Admin\Models\ModerationAction;
use App\Modules\Admin\Models\UserRestriction;
use App\Modules\Conversation\Models\Conversation;
use App\Modules\Conversation\Models\Message;
use App\Modules\Identity\Models\IdentityVerificationRecord;
use App\Modules\Identity\Models\PhoneVerificationRecord;
use App\Modules\Listing\Models\Listing;
use App\Modules\Listing\Models\ListingFavorite;
use App\Modules\Report\Models\ListingReport;
use App\Modules\Report\Models\UserReport;
use App\Modules\User\Enums\UserRole;
use App\Modules\User\Models\UserProfile;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property UserRole $role
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'phone', 'password', 'role'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return HasOne<UserProfile, $this>
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * @return HasMany<Listing, $this>
     */
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    /**
     * @return HasMany<ListingFavorite, $this>
     */
    public function favorites(): HasMany
    {
        return $this->hasMany(ListingFavorite::class);
    }

    /**
     * @return HasMany<PhoneVerificationRecord, $this>
     */
    public function phoneVerificationRecords(): HasMany
    {
        return $this->hasMany(PhoneVerificationRecord::class);
    }

    /**
     * @return HasMany<IdentityVerificationRecord, $this>
     */
    public function identityVerificationRecords(): HasMany
    {
        return $this->hasMany(IdentityVerificationRecord::class);
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function buyerConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function sellerConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * @return HasMany<ListingReport, $this>
     */
    public function listingReports(): HasMany
    {
        return $this->hasMany(ListingReport::class, 'reporter_id');
    }

    /**
     * @return HasMany<UserReport, $this>
     */
    public function submittedUserReports(): HasMany
    {
        return $this->hasMany(UserReport::class, 'reporter_id');
    }

    /**
     * @return HasMany<UserReport, $this>
     */
    public function receivedUserReports(): HasMany
    {
        return $this->hasMany(UserReport::class, 'reported_user_id');
    }

    /**
     * @return HasMany<UserRestriction, $this>
     */
    public function restrictions(): HasMany
    {
        return $this->hasMany(UserRestriction::class);
    }

    /**
     * @return HasMany<ModerationAction, $this>
     */
    public function moderationActions(): HasMany
    {
        return $this->hasMany(ModerationAction::class, 'admin_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }
}
