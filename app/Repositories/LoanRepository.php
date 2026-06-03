<?php

namespace App\Repositories;

use App\Models\Loan;

class LoanRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Loan::class;
    }
}
