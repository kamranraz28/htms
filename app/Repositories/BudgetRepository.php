<?php

namespace App\Repositories;

use App\Models\Budget;

class BudgetRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Budget::class;
    }
}
