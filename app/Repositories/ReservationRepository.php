<?php

namespace App\Repositories;

use App\Interfaces\ReservationRepositoryInterface;
use App\Models\Reservation;

class ReservationRepository extends BaseRepository implements ReservationRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Reservation::class;
    }

    public function findByGuest($guestId)
    {
        return $this->model->where('guest_id', $guestId)->orderBy('created_at', 'desc')->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }

    public function getReservationsByDateRange($startDate, $endDate)
    {
        return $this->model->whereBetween('created_at', [$startDate, $endDate])->get();
    }

    public function getCheckedInRooms($propertyId)
    {
        return $this->model->where('property_id', $propertyId)
            ->where('status', 'checked_in')
            ->with('reservationRooms.room')
            ->get();
    }

    public function getArrivalsToday($propertyId)
    {
        return $this->model->where('property_id', $propertyId)
            ->whereDate('check_in', today())
            ->where('status', 'confirmed')
            ->get();
    }

    public function getDeparturesToday($propertyId)
    {
        return $this->model->where('property_id', $propertyId)
            ->whereDate('check_out', today())
            ->whereIn('status', ['checked_in', 'confirmed'])
            ->get();
    }
}
