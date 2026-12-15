<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

/**
 * Local and demo data only. In production, assign users to warehouses in the UI.
 */
class WarehouseUserSeeder extends Seeder
{
    /**
     * User email => warehouse names. PLACEHOLDERS: change to your seeded users and warehouses.
     */
    public const ASSIGNMENTS = [
        'manager1@example.com' => ['Warehouse 1'],
        'manager2@example.com' => ['Warehouse 2'],
    ];

    public function run(): void
    {
        foreach (self::ASSIGNMENTS as $email => $warehouseNames) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $this->command?->warn("User [{$email}] not found, skipped.");

                continue;
            }

            $ids = Warehouse::whereIn('name', $warehouseNames)->pluck('id');

            if ($ids->count() !== count($warehouseNames)) {
                $this->command?->warn("Some warehouses for [{$email}] were not found.");
            }

            $user->warehouses()->syncWithoutDetaching($ids);
        }
    }
}
