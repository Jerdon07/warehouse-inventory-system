<?php

namespace App\Policies;

use App\Models\StockTransferReceiptItem;
use App\Models\User;

class StockTransferReceiptItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_stock_transfer_receipt_items');
    }

    public function view(User $user, StockTransferReceiptItem $stockTransferReceiptItem): bool
    {
        return $user->hasPermissionTo('view_stock_transfer_receipt_items');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_stock_transfer_receipt_items');
    }

    public function update(User $user, StockTransferReceiptItem $stockTransferReceiptItem): bool
    {
        return false;
    }

    public function delete(User $user, StockTransferReceiptItem $stockTransferReceiptItem): bool
    {
        return false;
    }
}
