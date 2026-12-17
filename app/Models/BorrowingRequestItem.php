<?php

namespace App\Models;

use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BorrowingRequestItem extends Model
{
    protected $fillable = ['borrowing_request_id', 'book_id', 'price_at_request', 'expected_return_date'];

    protected function casts(): array
    {
        return [
            'price_at_request' => 'decimal:2',
            'expected_return_date' => 'date',
            'actual_return_date' => 'date',
            'item_status' => ItemStatus::class,
        ];
    }

    public function borrowingRequest(): BelongsTo
    {
        return $this->belongsTo(BorrowingRequest::class);
    }

    public function book(): BelongsTo
    {
        // keep archived requests readable even if the book was soft-deleted
        return $this->belongsTo(Book::class)->withTrashed();
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }
}
