<?php

namespace App\Repositories;

use App\Models\VatReturn;

class VatReturnRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return VatReturn::class;
    }
}
