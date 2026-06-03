<?php

namespace App\Repositories;

use App\Models\PosPayment;

class PosPaymentRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PosPayment::class;
    }
}
