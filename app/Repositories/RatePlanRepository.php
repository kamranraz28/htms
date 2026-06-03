<?php

namespace App\Repositories;

use App\Models\RatePlan;

class RatePlanRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RatePlan::class;
    }
}
