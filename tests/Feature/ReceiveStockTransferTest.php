<?php

use App\Actions\ReceiveStockTransfer;
use App\Models\{Category, Product, StockTransfer, User, Warehouse, WarehouseLocation};
use App\StockMovementType;
use App\StockTransferStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('adds only the received quantity to the destination', function () {
    $user = User::factory()->create();
    $source = Warehouse::create(['name' => 'A', 'address' => 'A']);
    $destination = Warehouse::create(['name' => 'B', 'address' => 'B']);
    $from = WarehouseLocation::create(['warehouse_id' => $source->id]);
    $to = WarehouseLocation::create(['warehouse_id' => $destination->id]);
    $product = Product::create([
        'category_id' => Category::create(['name' => 'C'])->id,
        'name' => 'Cement', 'selling_price' => 1, 'minimum_stock' => 0, 'is_active' => true,
    ]);
    $transfer = StockTransfer::create([
        'from_warehouse_id' => $source->id,
        'to_warehouse_id' => $destination->id,
        'status' => StockTransferStatus::InTransit,
    ]);
    $transfer->stockMovements()->create([
        'product_id' => $product->id,
        'warehouse_location_id' => $from->id,
        'movement_type' => StockMovementType::TransferOut,
        'quantity' => -100,
        'performed_by' => $user->id,
    ]);

    app(ReceiveStockTransfer::class)->handle($transfer, [[
        'product_id' => $product->id,
        'receipts' => [['warehouse_location_id' => $to->id, 'quantity' => 95]],
    ]], 'Five bags damaged', $user);

    expect((float) $to->stockMovements()->sum('quantity'))->toBe(95.0)
        ->and($transfer->refresh()->status)->toBe(StockTransferStatus::Received);
});