<?php

namespace App\Repositories;

use App\Models\MenuCategory;

class MenuCategoryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return MenuCategory::class;
    }
}
