<?php

namespace App\Repositories;

use App\Models\CheckIn;

class CheckInRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return CheckIn::class;
    }
}
