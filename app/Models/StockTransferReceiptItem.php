<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['receipt_id', 'dispatch_item_id', 'received_quantity'])]
class StockTransferReceiptItem extends Model
{
    /** @use HasFactory<\Database\Factories\StockTransferReceiptItemFactory> */
    use HasFactory;

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(StockTransferReceipt::class);
    }

    public function dispatchItem(): BelongsTo
    {
        return $this->belongsTo(DispatchItem::class);
    }
}
