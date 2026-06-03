<?php

namespace App\Repositories;

use App\Models\EventResourceAllocation;

class EventResourceAllocationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return EventResourceAllocation::class;
    }
}
