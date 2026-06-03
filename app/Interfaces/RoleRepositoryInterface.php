<?php

namespace App\Interfaces;

interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    public function findByName($name);
    public function givePermissions($roleId, array $permissions);
    public function syncPermissions($roleId, array $permissions);
}
