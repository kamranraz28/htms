<?php

namespace App\Repositories;

use App\Models\RoomType;

class RoomTypeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RoomType::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function getWithPricing($roomTypeId)
    {
        return $this->model->with(['ratePlans', 'facilities'])->findOrFail($roomTypeId);
    }
}
