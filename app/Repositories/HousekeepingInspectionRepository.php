<?php

namespace App\Repositories;

use App\Models\HousekeepingInspection;

class HousekeepingInspectionRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return HousekeepingInspection::class;
    }
}
