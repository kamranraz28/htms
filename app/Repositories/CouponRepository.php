<?php

namespace App\Repositories;

use App\Models\Coupon;

class CouponRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Coupon::class;
    }
}
