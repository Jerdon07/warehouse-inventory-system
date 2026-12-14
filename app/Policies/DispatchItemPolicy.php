<?php

namespace App\Policies;

use App\Models\DispatchItem;
use App\Models\User;
use App\StockTransferDispatchStatus;
use Illuminate\Auth\Access\Response;

class DispatchItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_dispatch_items');
    }

    public function view(User $user, DispatchItem $dispatchItem): bool
    {
        return $user->hasPermissionTo('view_dispatch_items');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_dispatch_items');
    }

    public function update(User $user, DispatchItem $dispatchItem): bool
    {
        return $user->hasPermissionTo('update_dispatch_items')
            && $dispatchItem->dispatch->dispatched_by === $user->id
            && $dispatchItem->dispatch->status === StockTransferDispatchStatus::Draft;
    }

    public function delete(User $user, DispatchItem $dispatchItem): bool
    {
        return $user->hasPermissionTo('delete_dispatch_items')
            && $dispatchItem->dispatch->dispatched_by === $user->id
            && $dispatchItem->dispatch->status === StockTransferDispatchStatus::Draft;
    }
}
