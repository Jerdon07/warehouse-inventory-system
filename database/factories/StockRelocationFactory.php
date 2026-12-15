<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockRelocation;
use App\Models\User;
use App\Models\WarehouseLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockRelocation>
 */
class StockRelocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'from_location_id' => WarehouseLocation::factory(),
            'to_location_id' => fn (array $attributes) => WarehouseLocation::factory()->create([
                'warehouse_id' => WarehouseLocation::findOrFail($attributes['from_location_id'])->warehouse_id,
            ])->id,
            'quantity' => fake()->randomFloat(3, 1, 50),
            'moved_by' => User::factory(),
            'notes' => null,
        ];
    }
}
