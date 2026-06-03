<?php

namespace App\Repositories;

use App\Models\LoyaltyTier;

class LoyaltyTierRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LoyaltyTier::class;
    }
}
