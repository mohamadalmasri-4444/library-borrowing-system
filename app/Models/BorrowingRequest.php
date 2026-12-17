<?php

namespace App\Models;

use App\Enums\BorrowingRequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BorrowingRequest extends Model
{
    protected $fillable = ['user_id', 'delivery_address', 'location_details'];
    // status / *_at are changed by the state-transition code only.

    protected function casts(): array
    {
        return [
            'status' => BorrowingRequestStatus::class,
            'approved_at' => 'datetime',
            'sent_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    /** Owner sees all requests, a borrower sees only his own. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isOwner() ? $query : $query->where('user_id', $user->id);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BorrowingRequestItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }
}
