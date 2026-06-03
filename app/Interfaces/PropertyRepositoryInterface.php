<?php

namespace App\Interfaces;

interface PropertyRepositoryInterface extends BaseRepositoryInterface
{
    public function findByOwner($ownerId);
    public function getActiveProperties();
}
