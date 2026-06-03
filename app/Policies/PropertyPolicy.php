<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PropertyPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('properties.view');
    }

    public function view(User $user, Property $property): bool
    {
        return $user->can('properties.view');
    }

    public function create(User $user): bool
    {
        return $user->can('properties.create');
    }

    public function update(User $user, Property $property): bool
    {
        return $user->can('properties.update');
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->can('properties.delete');
    }

    public function restore(User $user, Property $property): bool
    {
        return $user->can('properties.restore');
    }

    public function forceDelete(User $user, Property $property): bool
    {
        return $user->can('properties.force-delete');
    }
}
