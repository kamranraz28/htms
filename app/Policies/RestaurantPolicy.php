<?php

namespace App\Policies;

use App\Models\User;

class RestaurantPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasAnyRole(['super-admin', 'property-admin', 'restaurant-manager', 'cashier'])) {
            return true;
        }

        return null;
    }
}
