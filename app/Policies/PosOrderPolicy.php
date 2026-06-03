<?php

namespace App\Policies;

use App\Models\PosOrder;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PosOrderPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('pos-orders.view');
    }

    public function view(User $user, PosOrder $posOrder): bool
    {
        return $user->can('pos-orders.view');
    }

    public function create(User $user): bool
    {
        return $user->can('pos-orders.create');
    }

    public function update(User $user, PosOrder $posOrder): bool
    {
        return $user->can('pos-orders.update');
    }

    public function delete(User $user, PosOrder $posOrder): bool
    {
        return $user->can('pos-orders.delete');
    }

    public function restore(User $user, PosOrder $posOrder): bool
    {
        return $user->can('pos-orders.restore');
    }

    public function forceDelete(User $user, PosOrder $posOrder): bool
    {
        return $user->can('pos-orders.force-delete');
    }
}
