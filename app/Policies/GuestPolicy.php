<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GuestPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('guests.view');
    }

    public function view(User $user, Guest $guest): bool
    {
        return $user->can('guests.view');
    }

    public function create(User $user): bool
    {
        return $user->can('guests.create');
    }

    public function update(User $user, Guest $guest): bool
    {
        return $user->can('guests.update');
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->can('guests.delete');
    }

    public function restore(User $user, Guest $guest): bool
    {
        return $user->can('guests.restore');
    }

    public function forceDelete(User $user, Guest $guest): bool
    {
        return $user->can('guests.force-delete');
    }
}
