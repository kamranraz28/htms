<?php

namespace App\Repositories;

use App\Interfaces\RoleRepositoryInterface;
use Spatie\Permission\Models\Role;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Role::class;
    }

    public function findByName($name)
    {
        return $this->model->where('name', $name)->first();
    }

    public function givePermissions($roleId, array $permissions)
    {
        $role = $this->findOrFail($roleId);
        $role->givePermissionTo($permissions);
        return $role->fresh();
    }

    public function syncPermissions($roleId, array $permissions)
    {
        $role = $this->findOrFail($roleId);
        $role->syncPermissions($permissions);
        return $role->fresh();
    }
}
