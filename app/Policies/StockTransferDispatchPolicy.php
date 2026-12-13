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
        return $user->hasPermissionTo('update_stock_transfer_dispatches')
            && $dispatch->dispatched_by === $user->id;
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete_any_stock_transfer_dispatches');
    }

    public function delete(User $user, StockTransferDispatch $dispatch): bool
    {
        return $user->hasPermissionTo('delete_stock_transfer_dispatches')
            && $dispatch->dispatched_by === $user->id;
    }
}
