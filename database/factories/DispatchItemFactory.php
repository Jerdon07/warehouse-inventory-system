<?php

namespace Database\Factories;

use App\Models\DispatchItem;
use App\Models\StockTransferDispatch;
use App\Models\StockTransferItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DispatchItem>
 */
class DispatchItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dispatch_id' => StockTransferDispatch::inRandomOrder()->value('id'),
            'stock_transfer_item_id' => StockTransferItem::inRandomOrder()->value('id'),
            'quantity' => fake()->numberBetween(1, 20),
        ];
    }
}
