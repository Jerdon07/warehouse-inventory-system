<?php

namespace Database\Factories;

use App\Models\DispatchItem;
use App\Models\StockTransferReceipt;
use App\Models\StockTransferReceiptItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransferReceiptItem>
 */
class StockTransferReceiptItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'receipt_id' => StockTransferReceipt::inRandomOrder()->value('id'),
            'dispatch_item_id' => DispatchItem::inRandomOrder()->value('id'),
            'received_quantity' => fake()->numberBetween(1, 20),
        ];
    }
}
