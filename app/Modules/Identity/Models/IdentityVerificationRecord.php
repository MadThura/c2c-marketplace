<?php

namespace App\Modules\Identity\Models;

use App\Models\User;
use App\Modules\Identity\Enums\IdentityDocumentType;
use App\Modules\Identity\Enums\VerificationStatus;
use Database\Factories\IdentityVerificationRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'document_type',
    'document_path',
    'status',
    'submitted_at',
    'reviewed_at',
    'reviewed_by',
    'rejection_reason',
])]
class IdentityVerificationRecord extends Model
{
    /** @use HasFactory<IdentityVerificationRecordFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'document_type' => IdentityDocumentType::class,
            'status' => VerificationStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): IdentityVerificationRecordFactory
    {
        return IdentityVerificationRecordFactory::new();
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
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
