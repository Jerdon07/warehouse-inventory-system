<?php

namespace App\Policies;

use App\Models\StockTransferReceipt;
use App\Models\User;

class StockTransferReceiptPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_stock_transfer_receipts');
    }

    public function view(User $user, StockTransferReceipt $stockTransferReceipt): bool
    {
        return $user->hasPermissionTo('view_stock_transfer_receipts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_stock_transfer_receipts');
    }

    public function update(User $user, StockTransferReceipt $dispatch): bool
    {
        return false;
    }

    public function delete(User $user, StockTransferReceipt $dispatch): bool
    {
        return false;
    }
}
