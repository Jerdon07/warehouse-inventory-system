<?php

namespace App\Models;

use App\StockMovementType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'warehouse_location_id', 'performed_by', 'movement_type', 'quantity', 'referenceable_type', 'referenceable_id', 'notes'])]
class StockMovement extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'movement_type' => StockMovementType::class,
            'quantity' => 'decimal:3',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouseLocation(): BelongsTo
    {
        return $this->belongsTo(WarehouseLocation::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function scopeOnHandByLocation(Builder $query, int $productId, int $warehouseId): void
    {
        $query->where('product_id', $productId)
            ->whereHas('warehouseLocation', fn (Builder $q) => $q->where('warehouse_id', $warehouseId))
            ->selectRaw('warehouse_location_id, SUM(quantity) as on_hand')
            ->groupBy('warehouse_location_id')
            ->havingRaw('SUM(quantity) > 0')
            ->orderByRaw('SUM(quantity) DESC');
    }
}
