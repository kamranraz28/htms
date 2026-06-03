<?php

namespace App\Repositories;

use App\Models\InventoryItem;

class InventoryItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return InventoryItem::class;
    }

    public function findByWarehouse($warehouseId)
    {
        return $this->model->where('warehouse_id', $warehouseId)->get();
    }

    public function getLowStockItems($threshold = 10)
    {
        return $this->model->where('current_stock', '<=', $threshold)->get();
    }

    public function findByCategory($categoryId)
    {
        return $this->model->where('category_id', $categoryId)->get();
    }
}
