<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoomPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('rooms.view');
    }

    public function view(User $user, Room $room): bool
    {
        return $user->can('rooms.view');
    }

    public function create(User $user): bool
    {
        return $user->can('rooms.create');
    }

    public function update(User $user, Room $room): bool
    {
        return $user->can('rooms.update');
    }

    public function delete(User $user, Room $room): bool
    {
        return $user->can('rooms.delete');
    }

    public function restore(User $user, Room $room): bool
    {
        return $user->can('rooms.restore');
    }

    public function forceDelete(User $user, Room $room): bool
    {
        return $user->can('rooms.force-delete');
    }
}
