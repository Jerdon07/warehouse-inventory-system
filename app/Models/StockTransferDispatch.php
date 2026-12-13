<?php

namespace App\Models;

use App\StockTransferDispatchStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['stock_transfer_id', 'dispatched_at', 'dispatched_by', 'status'])]
class StockTransferDispatch extends Model
{
    /** @use HasFactory<\Database\Factories\StockTransferDispatchFactory> */
    use HasFactory;

    protected function casts()
    {
        return [
            'dispatched_at' => 'datetime',
            'status' => StockTransferDispatchStatus::class,
        ];
    }

    public function stockTransfer(): BelongsTo
    {
        return $this->belongsTo(StockTransfer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DispatchItem::class);
    }

    public function dispatchedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
