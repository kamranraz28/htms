<?php

namespace App\Repositories;

use App\Models\Vehicle;

class VehicleRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Vehicle::class;
    }

    public function getAvailableVehicles()
    {
        return $this->model->where('status', 'available')->get();
    }

    public function findByType($type)
    {
        return $this->model->where('type', $type)->get();
    }
}
