<?php

namespace App\Policies;

use App\Models\User;

class JournalEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
    }

    public function view(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
    }

    public function update(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
    }

    public function delete(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
    }
}
