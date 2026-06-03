<?php

namespace App\Repositories;

use App\Models\MenuItem;

class MenuItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return MenuItem::class;
    }

    public function findByCategory($categoryId)
    {
        return $this->model->where('menu_category_id', $categoryId)->get();
    }

    public function findByOutlet($outletId)
    {
        return $this->model->where('outlet_id', $outletId)->get();
    }
}
