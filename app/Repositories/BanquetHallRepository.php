<?php

namespace App\Repositories;

use App\Models\BanquetHall;

class BanquetHallRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return BanquetHall::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function getAvailableHalls($date, $startTime, $endTime)
    {
        return $this->model->whereDoesntHave('eventBookings', function ($q) use ($date, $startTime, $endTime) {
            $q->whereDate('event_date', $date)
              ->where(function ($q) use ($startTime, $endTime) {
                  $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime]);
              })->where('status', '!=', 'cancelled');
        })->get();
    }
}
