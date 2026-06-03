<?php

namespace App\Repositories;

use App\Models\Recipe;

class RecipeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Recipe::class;
    }
}
