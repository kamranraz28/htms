<?php

namespace App\Repositories;

use App\Interfaces\BranchRepositoryInterface;
use App\Models\Branch;

class BranchRepository extends BaseRepository implements BranchRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Branch::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }
}
