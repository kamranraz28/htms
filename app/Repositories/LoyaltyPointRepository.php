<?php

namespace App\Repositories;

use App\Models\LoyaltyPoint;

class LoyaltyPointRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LoyaltyPoint::class;
    }
}
