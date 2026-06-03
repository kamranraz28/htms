<?php

namespace App\Repositories;

use App\Models\ShiftAssignment;

class ShiftAssignmentRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return ShiftAssignment::class;
    }
}
