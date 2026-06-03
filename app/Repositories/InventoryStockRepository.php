<?php

namespace App\Repositories;

use App\Models\InventoryStock;

class InventoryStockRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return InventoryStock::class;
    }
}
