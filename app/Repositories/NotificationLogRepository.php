<?php

namespace App\Repositories;

use App\Models\NotificationLog;

class NotificationLogRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return NotificationLog::class;
    }
}
