<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\WarehouseLocation;
use App\StockMovementType;
use App\StockTransferStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DispatchStockTransfer
{
    public function handle(StockTransfer $transfer, array $lines, User $by): void
    {
        DB::transaction(function () use ($transfer, $lines, $by) {
            $transfer = StockTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();

            if ($transfer->status !== StockTransferStatus::Approved) {
                $this->fail('Transfer is not approved.');
            }

            $lines = collect($lines)->keyBy('id');

            foreach ($transfer->items()->orderBy('product_id')->get() as $item) {
                Product::withTrashed()->whereKey($item->product_id)->lockForUpdate()->first();

                $picked = '0.000';
                $seen = [];

                foreach ($lines->get($item->id)['picks'] ?? [] as $pick) {
                    $location = WarehouseLocation::findOrFail($pick['warehouse_location_id']);
                    $quantity = $this->decimal($pick['quantity']);

                    if ($location->warehouse_id !== $transfer->from_warehouse_id) {
                        $this->fail('Location is not in the source warehouse.');
                    }

                    if (in_array($location->id, $seen, true)) {
                        $this->fail('Same location used twice for one product.');
                    }
                    $seen[] = $location->id;

                    if (bccomp($quantity, '0', 3) <= 0) {
                        $this->fail('Quantity must be above zero.');
                    }

                    $onHand = $this->decimal(StockMovement::query()
                        ->where('product_id', $item->product_id)
                        ->whereBelongsTo($location)
                        ->sum('quantity'));

                    if (bccomp($onHand, $quantity, 3) < 0) {
                        $this->fail("Only {$onHand} on hand at {$location->full_location}.");
                    }

                    $transfer->stockMovements()->create([
                        'product_id' => $item->product_id,
                        'warehouse_location_id' => $location->id,
                        'movement_type' => StockMovementType::TransferOut,
                        'quantity' => '-'.$quantity,
                        'performed_by' => $by->id,
                    ]);

                    $picked = bcadd($picked, $quantity, 3);
                }

                if (bccomp($picked, $this->decimal($item->quantity), 3) > 0) {
                    $this->fail("You cannot send more than the {$item->quantity} requested.");
                }
            }

            if (! $transfer->stockMovements()->exists()) {
                $this->fail('Pick at least one item.');
            }

            $transfer->update(['status' => StockTransferStatus::InProgress]);
        });
    }

    private function decimal(mixed $value): string
    {
        return number_format((float) $value, 3, '.', '');
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['items' => $message]);
    }
}