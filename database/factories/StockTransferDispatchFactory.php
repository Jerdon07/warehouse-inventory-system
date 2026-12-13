<?php

namespace Database\Factories;

use App\Models\StockTransfer;
use App\Models\StockTransferDispatch;
use App\Models\User;
use App\StockTransferDispatchStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransferDispatch>
 */
class StockTransferDispatchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock_transfer_id' => StockTransfer::inRandomOrder()->value('id'),
            'dispatched_at' => now(),
            'dispatched_by' => User::whereRelation('roles', 'name', 'Warehouse Manager')
                ->inRandomOrder()->value('id'),
            'status' => StockTransferDispatchStatus::Dispatched,
        ];
    }
}
