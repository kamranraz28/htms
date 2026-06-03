<?php

namespace App\Interfaces;

interface RoomRepositoryInterface extends BaseRepositoryInterface
{
    public function findAvailable($checkIn, $checkOut, $roomTypeId = null);
    public function updateStatus($roomId, $status);
}
