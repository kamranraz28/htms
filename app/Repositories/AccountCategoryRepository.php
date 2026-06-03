<?php

namespace App\Repositories;

use App\Models\AccountCategory;

class AccountCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return AccountCategory::class;
    }
}
