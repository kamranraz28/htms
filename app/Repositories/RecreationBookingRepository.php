<?php

namespace App\Repositories;

use App\Models\RecreationBooking;

class RecreationBookingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RecreationBooking::class;
    }
}
