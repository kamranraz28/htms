<?php

namespace App\Repositories;

use App\Models\PurchaseRequisition;

class PurchaseRequisitionRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PurchaseRequisition::class;
    }
}
