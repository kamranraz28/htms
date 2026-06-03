<?php

namespace App\Repositories;

use App\Models\TravelAgent;

class TravelAgentRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return TravelAgent::class;
    }
}
