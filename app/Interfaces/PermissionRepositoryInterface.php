<?php

namespace App\Interfaces;

interface PermissionRepositoryInterface extends BaseRepositoryInterface
{
    public function findByName($name);
    public function getByGuard($guardName);
}
