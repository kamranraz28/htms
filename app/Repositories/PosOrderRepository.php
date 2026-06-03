<?php

namespace App\Repositories;

use App\Models\PosOrder;

class PosOrderRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PosOrder::class;
    }

    public function findByOutlet($outletId)
    {
        return $this->model->where('outlet_id', $outletId)->get();
    }

    public function getOrdersByDateRange($startDate, $endDate)
    {
        return $this->model->whereBetween('created_at', [$startDate, $endDate])->get();
    }

    public function getPendingOrders($outletId)
    {
        return $this->model->where('outlet_id', $outletId)
            ->where('status', 'pending')
            ->get();
    }
}
