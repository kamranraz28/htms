<?php

namespace App\Repositories;

use App\Models\CheckOut;

class CheckOutRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return CheckOut::class;
    }
}
