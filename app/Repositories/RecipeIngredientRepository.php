<?php

namespace App\Repositories;

use App\Models\RecipeIngredient;

class RecipeIngredientRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return RecipeIngredient::class;
    }
}
