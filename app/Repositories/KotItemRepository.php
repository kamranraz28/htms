<?php

namespace App\Repositories;

use App\Models\KOTItem;

class KotItemRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return KOTItem::class;
    }
}
