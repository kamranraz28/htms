<?php

namespace App\Repositories;

use App\Models\TableReservation;

class TableReservationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return TableReservation::class;
    }
}
