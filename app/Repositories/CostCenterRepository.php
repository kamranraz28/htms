<?php

namespace App\Repositories;

use App\Models\CostCenter;

class CostCenterRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return CostCenter::class;
    }
}
