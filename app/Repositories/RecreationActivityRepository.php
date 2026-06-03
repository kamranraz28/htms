<?php

namespace App\Repositories;

use App\Models\RecreationActivity;

class RecreationActivityRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RecreationActivity::class;
    }
}
