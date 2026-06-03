<?php

namespace App\Repositories;

use App\Interfaces\PermissionRepositoryInterface;
use Spatie\Permission\Models\Permission;

class PermissionRepository extends BaseRepository implements PermissionRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Permission::class;
    }

    public function findByName($name)
    {
        return $this->model->where('name', $name)->first();
    }

    public function getByGuard($guardName)
    {
        return $this->model->where('guard_name', $guardName)->get();
    }
}
