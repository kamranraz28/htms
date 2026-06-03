<?php

namespace App\Repositories;

use App\Models\Designation;

class DesignationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Designation::class;
    }
}
