<?php

namespace App\Repositories;

use App\Models\Waitlist;

class WaitlistRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Waitlist::class;
    }
}
