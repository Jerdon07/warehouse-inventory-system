<?php

namespace Database\Factories;

use App\Models\StockTransfer;
use App\Models\StockTransferDispatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransferDispatch>
 */
class StockTransferDispatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'stock_transfer_id' => StockTransfer::factory()->inProgress(),
            'dispatched_by' => User::factory(),
            'dispatched_at' => now(),
            'cancelled_by' => null,
            'cancelled_at' => null,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'cancelled_by' => User::factory(),
            'cancelled_at' => now(),
        ]);
    }
}
