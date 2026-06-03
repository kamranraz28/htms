<?php

namespace App\Repositories;

use App\Models\GrnItem;

class GrnItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return GrnItem::class;
    }
}
