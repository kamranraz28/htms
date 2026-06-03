<?php

namespace App\Repositories;

use App\Models\ActivityLog;

class ActivityLogRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return ActivityLog::class;
    }
}
