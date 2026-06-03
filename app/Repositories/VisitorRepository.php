<?php

namespace App\Repositories;

use App\Models\Visitor;

class VisitorRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Visitor::class;
    }
}
