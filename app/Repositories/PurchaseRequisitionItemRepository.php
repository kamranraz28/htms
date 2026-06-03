<?php

namespace App\Repositories;

use App\Models\PurchaseRequisitionItem;

class PurchaseRequisitionItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PurchaseRequisitionItem::class;
    }
}
