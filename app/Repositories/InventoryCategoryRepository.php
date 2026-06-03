<?php

namespace App\Repositories;

use App\Models\InventoryCategory;

class InventoryCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return InventoryCategory::class;
    }
}
