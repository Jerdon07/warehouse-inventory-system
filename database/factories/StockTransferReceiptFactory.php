<?php

namespace Database\Factories;

use App\Models\StockTransfer;
use App\Models\StockTransferReceipt;
use App\Models\User;
use App\StockTransferStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransferReceipt>
 */
class StockTransferReceiptFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock_transfer_id' => StockTransfer::where('status', StockTransferStatus::InTransit)
                ->inRandomOrder()->value('id'),
            'received_at' => now(),
            'received_by' => User::whereRelation('roles', 'name', 'Warehouse Staff')
                ->inRandomOrder()->value('id'),
        ];
    }
}
