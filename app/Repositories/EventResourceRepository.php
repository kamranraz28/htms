<?php

namespace App\Repositories;

use App\Models\EventResource;

class EventResourceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return EventResource::class;
    }
}
