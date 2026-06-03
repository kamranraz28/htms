<?php

namespace App\Repositories;

use App\Models\BedType;

class BedTypeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return BedType::class;
    }
}
