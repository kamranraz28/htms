<?php

namespace App\Repositories;

use App\Models\Invoice;

class InvoiceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Invoice::class;
    }

    public function findByGuest($guestId)
    {
        return $this->model->where('guest_id', $guestId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getPendingInvoices($propertyId)
    {
        return $this->model->where('property_id', $propertyId)
            ->whereIn('status', ['pending', 'overdue'])
            ->get();
    }
}
