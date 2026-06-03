<?php

namespace App\Repositories;

use App\Models\GoodsReceivedNote;

class GoodsReceivedNoteRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return GoodsReceivedNote::class;
    }
}
