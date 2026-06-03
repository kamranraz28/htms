<?php

namespace App\Repositories;

use App\Models\GuestCompany;

class GuestCompanyRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return GuestCompany::class;
    }
}
