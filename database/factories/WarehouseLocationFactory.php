<?php

namespace Database\Factories;

use App\Models\Warehouse;
use App\Models\WarehouseLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WarehouseLocation>
 */
class WarehouseLocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'code' => strtoupper(fake()->unique()->bothify('??-##-##')),
            'zone' => fake()->randomElement(['A', 'B', 'C']),
            'aisle' => (string) fake()->numberBetween(1, 20),
            'rack' => (string) fake()->numberBetween(1, 10),
            'shelf' => (string) fake()->numberBetween(1, 6),
            'bin' => (string) fake()->numberBetween(1, 12),
            'description' => null,
        ];
    }
}
