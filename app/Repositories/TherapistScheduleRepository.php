<?php

namespace App\Repositories;

use App\Models\TherapistSchedule;

class TherapistScheduleRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return TherapistSchedule::class;
    }
}
