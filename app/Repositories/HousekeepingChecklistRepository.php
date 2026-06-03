<?php

namespace App\Repositories;

use App\Models\HousekeepingChecklist;

class HousekeepingChecklistRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return HousekeepingChecklist::class;
    }
}
