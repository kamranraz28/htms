<?php

namespace App\Repositories;

use App\Models\Driver;

class DriverRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Driver::class;
    }
}
