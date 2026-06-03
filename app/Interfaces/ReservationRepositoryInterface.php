<?php

namespace App\Interfaces;

interface ReservationRepositoryInterface extends BaseRepositoryInterface
{
    public function findByGuest($guestId);
    public function findByStatus($status);
    public function getReservationsByDateRange($startDate, $endDate);
    public function getCheckedInRooms($propertyId);
    public function getArrivalsToday($propertyId);
    public function getDeparturesToday($propertyId);
}
