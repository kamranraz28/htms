<?php

namespace App\Repositories;

use App\Models\Table;

class TableRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Table::class;
    }
}
