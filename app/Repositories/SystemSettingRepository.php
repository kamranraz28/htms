<?php

namespace App\Repositories;

use App\Models\SystemSetting;

class SystemSettingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return SystemSetting::class;
    }
}
