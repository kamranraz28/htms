<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;

class PurchaseOrderRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PurchaseOrder::class;
    }

    public function findByVendor($vendorId)
    {
        return $this->model->where('vendor_id', $vendorId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getPendingOrders()
    {
        return $this->model->whereIn('status', ['pending', 'approved'])->get();
    }
}
