<?php

namespace App\Repositories;

use App\Models\HousekeepingTask;

class HousekeepingTaskRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return HousekeepingTask::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function findByAssignee($assigneeId)
    {
        return $this->model->where('assigned_to', $assigneeId)->get();
    }

    public function findByStatus($status)
    {
        return $this->model->where('status', $status)->get();
    }
}
