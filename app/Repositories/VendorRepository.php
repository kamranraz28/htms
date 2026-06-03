<?php

namespace App\Repositories;

use App\Models\Vendor;

class VendorRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Vendor::class;
    }

    public function findByCategory($categoryId)
    {
        return $this->model->where('category_id', $categoryId)->get();
    }

    public function getActiveVendors()
    {
        return $this->model->where('status', 'active')->get();
    }
}
