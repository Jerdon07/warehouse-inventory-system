<?php

namespace Database\Factories;

use App\Models\StockTransferDispatch;
use App\Models\StockTransferReceipt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransferReceipt>
 */
class StockTransferReceiptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dispatch_id' => StockTransferDispatch::factory(),
            'received_by' => User::factory(),
            'received_at' => now(),
            'notes' => null,
        ];
    }
}
