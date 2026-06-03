<?php

namespace App\Repositories;

use App\Models\PaymentMethod;

class PaymentMethodRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PaymentMethod::class;
    }
}
