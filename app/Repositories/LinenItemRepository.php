<?php

namespace App\Repositories;

use App\Models\LinenItem;

class LinenItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LinenItem::class;
    }
}
