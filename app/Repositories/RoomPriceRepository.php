<?php

namespace App\Repositories;

use App\Models\RoomPrice;

class RoomPriceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RoomPrice::class;
    }
}
