<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['dispatch_id', 'stock_transfer_item_id', 'quantity'])]
class DispatchItem extends Model
{
    /** @use HasFactory<\Database\Factories\DispatchItemFactory> */
    use HasFactory;

    public function dispatch(): BelongsTo
    {
        return $this->belongsTo(StockTransferDispatch::class);
    }

    public function stockTransferItem(): BelongsTo
    {
        return $this->belongsTo(StockTransferItem::class);
    }

    public function receiptItems(): HasMany
    {
        return $this->hasMany(StockTransferReceiptItem::class);
    }
}
