<?php

namespace App\Repositories;

use App\Models\Shift;

class ShiftRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Shift::class;
    }
}
