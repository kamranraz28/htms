<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReservationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('reservations.view');
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.view');
    }

    public function create(User $user): bool
    {
        return $user->can('reservations.create');
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.update');
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.delete');
    }

    public function restore(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.restore');
    }

    public function forceDelete(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.force-delete');
    }
}
