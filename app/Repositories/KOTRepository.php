<?php

namespace App\Repositories;

use App\Models\KOT;

class KOTRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return KOT::class;
    }

    public function findByOrder($orderId)
    {
        return $this->model->where('pos_order_id', $orderId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getPendingKOTs($outletId)
    {
        return $this->model->where('outlet_id', $outletId)
            ->where('status', 'pending')
            ->get();
    }
}
