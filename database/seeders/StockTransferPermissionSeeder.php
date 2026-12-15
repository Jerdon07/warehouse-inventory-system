<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class StockTransferPermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        // stock transfers
        'view_any_stock_transfers',
        'view_stock_transfers',
        'create_stock_transfers',
        'update_stock_transfers',
        'approve_stock_transfers',
        'reject_stock_transfers',
        'receive_stock_transfers',
        // dispatches (receipts are covered by receive_stock_transfers)
        'view_any_stock_transfer_dispatches',
        'view_stock_transfer_dispatches',
        'create_stock_transfer_dispatches',
        'cancel_stock_transfer_dispatches',
        // bin-to-bin relocations
        'view_any_stock_relocations',
        'view_stock_relocations',
        'create_stock_relocations',
    ];

    /**
     * Role name => permission names, or '*' for all of them.
     * PLACEHOLDER role names: change them to match your roles table.
     */
    public const ROLE_PERMISSIONS = [
        'admin' => '*',
        'warehouse_manager' => [
            'view_any_stock_transfers',
            'view_stock_transfers',
            'create_stock_transfers',
            'update_stock_transfers',
            'approve_stock_transfers',
            'reject_stock_transfers',
            'receive_stock_transfers',
            'view_any_stock_transfer_dispatches',
            'view_stock_transfer_dispatches',
            'create_stock_transfer_dispatches',
            'cancel_stock_transfer_dispatches',
            'view_any_stock_relocations',
            'view_stock_relocations',
            'create_stock_relocations',
        ],
        'warehouse_staff' => [
            'view_any_stock_transfers',
            'view_stock_transfers',
            'view_any_stock_transfer_dispatches',
            'view_stock_transfer_dispatches',
            'view_any_stock_relocations',
            'view_stock_relocations',
            'create_stock_relocations',
        ],
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        foreach (self::ROLE_PERMISSIONS as $roleName => $names) {
            $role = Role::where('name', $roleName)->first();

            if (! $role) {
                $this->command?->warn("Role [{$roleName}] not found, skipped.");

                continue;
            }

            $ids = Permission::whereIn('name', $names === '*' ? self::PERMISSIONS : $names)->pluck('id');

            $role->permissions()->syncWithoutDetaching($ids);
        }
    }
}
