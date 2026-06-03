<?php

namespace App\Repositories;

use App\Models\Backup;

class BackupRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Backup::class;
    }
}
