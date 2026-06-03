<?php

namespace App\Repositories;

use App\Models\FixedAsset;

class FixedAssetRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return FixedAsset::class;
    }
}
