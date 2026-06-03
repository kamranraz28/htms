<?php

namespace App\Repositories;

use App\Models\CampaignAnalytic;

class CampaignAnalyticRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return CampaignAnalytic::class;
    }
}
