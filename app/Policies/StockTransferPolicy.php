<?php

namespace Database\Factories;

use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use App\StockTransferStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockTransfer>
 */
class StockTransferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'from_warehouse_id' => Warehouse::factory(),
            'to_warehouse_id' => Warehouse::factory(),
            'status' => StockTransferStatus::Pending,
            'requested_by' => User::factory(),
            'approved_by' => null,
            'closed_by' => null,
            'closed_at' => null,
            'close_reason' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => StockTransferStatus::Approved,
            'approved_by' => User::factory(),
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn () => [
            'status' => StockTransferStatus::InProgress,
            'approved_by' => User::factory(),
        ]);
    }

    public function closed(?string $reason = null): static
    {
        return $this->state(fn () => [
            'status' => StockTransferStatus::Closed,
            'approved_by' => User::factory(),
            'closed_by' => User::factory(),
            'closed_at' => now(),
            'close_reason' => $reason,
        ]);
    }
}
