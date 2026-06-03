<?php

namespace App\Repositories;

use App\Models\EventType;

class EventTypeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return EventType::class;
    }
}
