<?php

namespace App\Repositories;

use App\Models\EventBooking;

class EventBookingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return EventBooking::class;
    }

    public function findByHall($hallId)
    {
        return $this->model->where('banquet_hall_id', $hallId)->get();
    }

    public function getBookingsByDateRange($startDate, $endDate)
    {
        return $this->model->whereBetween('event_date', [$startDate, $endDate])->get();
    }
}
