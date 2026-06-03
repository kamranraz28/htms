<?php

namespace App\Repositories;

use App\Models\PromoCode;

class PromoCodeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return PromoCode::class;
    }
}
