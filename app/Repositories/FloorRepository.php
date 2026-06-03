<?php

namespace App\Repositories;

use App\Models\Floor;

class FloorRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Floor::class;
    }
}
