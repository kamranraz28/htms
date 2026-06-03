<?php

namespace App\Repositories;

use App\Models\Building;

class BuildingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Building::class;
    }
}
