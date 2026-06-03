<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MenuItemPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('menu-items.view');
    }

    public function view(User $user, MenuItem $menuItem): bool
    {
        return $user->can('menu-items.view');
    }

    public function create(User $user): bool
    {
        return $user->can('menu-items.create');
    }

    public function update(User $user, MenuItem $menuItem): bool
    {
        return $user->can('menu-items.update');
    }

    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $user->can('menu-items.delete');
    }

    public function restore(User $user, MenuItem $menuItem): bool
    {
        return $user->can('menu-items.restore');
    }

    public function forceDelete(User $user, MenuItem $menuItem): bool
    {
        return $user->can('menu-items.force-delete');
    }
}
