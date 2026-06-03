<?php

namespace App\Repositories;

use App\Interfaces\RoomRepositoryInterface;
use App\Models\Room;

class RoomRepository extends BaseRepository implements RoomRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Room::class;
    }

    public function findAvailable($checkIn, $checkOut, $roomTypeId = null)
    {
        $query = $this->model->whereDoesntHave('reservationRooms', function ($q) use ($checkIn, $checkOut) {
            $q->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($q) use ($checkIn, $checkOut) {
                      $q->where('check_in', '<=', $checkIn)
                        ->where('check_out', '>=', $checkOut);
                  });
            })->whereNull('deleted_at');
        })->where('status', 'available');

        if ($roomTypeId) {
            $query->where('room_type_id', $roomTypeId);
        }

        return $query->get();
    }

    public function updateStatus($roomId, $status)
    {
        $room = $this->findOrFail($roomId);
        $room->update(['status' => $status]);
        return $room->fresh();
    }
}
