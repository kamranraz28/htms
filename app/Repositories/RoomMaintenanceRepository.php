<?php

namespace App\Repositories;

use App\Models\RoomMaintenance;

class RoomMaintenanceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RoomMaintenance::class;
    }
}
