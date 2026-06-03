<?php

namespace App\Repositories;

use App\Models\LaundryItem;

class LaundryItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LaundryItem::class;
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getPendingItems()
    {
        return $this->model->where('status', 'pending')->get();
    }
}
