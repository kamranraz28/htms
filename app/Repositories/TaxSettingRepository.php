<?php

namespace App\Repositories;

use App\Models\TaxSetting;

class TaxSettingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return TaxSetting::class;
    }
}
