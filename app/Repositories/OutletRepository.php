<?php

namespace App\Repositories;

use App\Models\Outlet;

class OutletRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Outlet::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function getByType($type)
    {
        return $this->model->where('type', $type)->get();
    }
}
