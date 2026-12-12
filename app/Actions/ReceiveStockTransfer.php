<?php

namespace App\Actions;

use App\Models\StockTransfer;
use App\Models\User;
use App\Models\WarehouseLocation;
use App\StockMovementType;
use App\StockTransferStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceiveStockTransfer
{
    public function handle(StockTransfer $transfer, array $lines, ?string $notes, User $by): void
    {
        DB::transaction(function () use ($transfer, $lines, $notes, $by) {
            $transfer = StockTransfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();

            if ($transfer->status !== StockTransferStatus::InTransit) {
                $this->fail('Transfer is not in transit.');
            }

            $sent = $transfer->stockMovements()
                ->where('movement_type', StockMovementType::TransferOut)
                ->selectRaw('product_id, -SUM(quantity) as sent')
                ->groupBy('product_id')
                ->pluck('sent', 'product_id');

            $lines = collect($lines)->keyBy('product_id');
            $isShort = false;

            foreach ($sent as $productId => $sentQuantity) {
                $received = '0.000';

                foreach ($lines->get($productId)['receipts'] ?? [] as $receipt) {
                    $location = WarehouseLocation::findOrFail($receipt['warehouse_location_id']);
                    $quantity = $this->decimal($receipt['quantity']);

                    if ($location->warehouse_id !== $transfer->to_warehouse_id) {
                        $this->fail('Location is not in the destination warehouse.');
                    }

                    if (bccomp($quantity, '0', 3) <= 0) {
                        $this->fail('Quantity must be above zero.');
                    }

                    $transfer->stockMovements()->create([
                        'product_id' => $productId,
                        'warehouse_location_id' => $location->id,
                        'movement_type' => StockMovementType::TransferIn,
                        'quantity' => $quantity,
                        'performed_by' => $by->id,
                    ]);

                    $received = bcadd($received, $quantity, 3);
                }

                $comparison = bccomp($received, $this->decimal($sentQuantity), 3);

                if ($comparison > 0) {
                    $this->fail('You cannot receive more than was sent.');
                }

                $isShort = $isShort || $comparison < 0;
            }

            if ($isShort && blank($notes)) {
                $this->fail('Explain the shortage in the notes.');
            }

            $transfer->update([
                'status' => StockTransferStatus::Received,
                'receipt_notes' => $notes,
            ]);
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