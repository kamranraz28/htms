<?php

namespace App\Interfaces;

interface BranchRepositoryInterface extends BaseRepositoryInterface
{
    public function findByProperty($propertyId);
}
