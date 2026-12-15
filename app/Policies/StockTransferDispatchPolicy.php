<?php

namespace App\Policies;

use App\Models\StockTransferDispatch;
use App\Models\User;

class StockTransferDispatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_stock_transfer_dispatches');
    }

    public function view(User $user, StockTransferDispatch $dispatch): bool
    {
        return $user->hasPermissionTo('view_stock_transfer_dispatches');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_stock_transfer_dispatches');
    }

    public function update(User $user, StockTransferDispatch $dispatch): bool
    {
        return false;
    }

    public function cancel(User $user, StockTransferDispatch $dispatch): bool
    {
        return $user->hasPermissionTo('cancel_stock_transfer_dispatches')
            && $dispatch->cancelled_at === null
            && $user->worksAt($dispatch->stockTransfer->from_warehouse_id)
            && ! $dispatch->receipts()->exists();
    }
}
