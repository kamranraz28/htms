<?php

namespace App\Repositories;

use App\Models\AssetDepreciation;

class AssetDepreciationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return AssetDepreciation::class;
    }
}
