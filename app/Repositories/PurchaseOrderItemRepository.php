<?php

namespace App\Repositories;

use App\Models\PurchaseOrderItem;

class PurchaseOrderItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PurchaseOrderItem::class;
    }
}
