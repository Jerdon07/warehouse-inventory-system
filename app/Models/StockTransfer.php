<?php

namespace App\Models;

use App\StockTransferStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['from_warehouse_id', 'to_warehouse_id', 'status', 'requested_by', 'approved_by', 'closed_by', 'closed_at', 'close_reason'])]
class StockTransfer extends Model
{
    protected function casts(): array
    {
        return [
            'status' => StockTransferStatus::class,
            'closed_at' => 'datetime',
        ];
    }

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class);
    }

    public function dispatches(): HasMany
    {
        return $this->hasMany(StockTransferDispatch::class);
    }

    public function receipts(): HasManyThrough
    {
        return $this->hasManyThrough(StockTransferReceipt::class, StockTransferDispatch::class, 'stock_transfer_id', 'dispatch_id');
    }

    public function getTransferNumberAttribute(): string
    {
        return 'ST-'.str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}
