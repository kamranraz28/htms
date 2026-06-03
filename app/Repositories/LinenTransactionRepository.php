<?php

namespace App\Repositories;

use App\Models\LinenTransaction;

class LinenTransactionRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return LinenTransaction::class;
    }
}
