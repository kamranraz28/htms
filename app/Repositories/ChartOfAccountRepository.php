<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;

class ChartOfAccountRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return ChartOfAccount::class;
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
