<?php

namespace App\Repositories;

use App\Models\StockMovement;

class StockMovementRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return StockMovement::class;
    }
}
