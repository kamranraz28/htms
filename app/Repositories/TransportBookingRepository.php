<?php

namespace App\Repositories;

use App\Models\TransportBooking;

class TransportBookingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return TransportBooking::class;
    }

    public function findByGuest($guestId)
    {
        return $this->model->where('guest_id', $guestId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getActiveTrips()
    {
        return $this->model->where('status', 'in_progress')->get();
    }
}
