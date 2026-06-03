<?php

namespace App\Repositories;

use App\Interfaces\PropertyRepositoryInterface;
use App\Models\Property;

class PropertyRepository extends BaseRepository implements PropertyRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Property::class;
    }

    public function findByOwner($ownerId)
    {
        return $this->model->where('owner_id', $ownerId)->get();
    }

    public function getActiveProperties()
    {
        return $this->model->where('status', 'active')->get();
    }
}
