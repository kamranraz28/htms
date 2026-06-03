<?php

namespace App\Repositories;

use App\Models\RoomCategory;

class RoomCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RoomCategory::class;
    }
}
