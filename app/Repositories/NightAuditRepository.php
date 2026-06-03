<?php

namespace App\Repositories;

use App\Models\NightAudit;

class NightAuditRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return NightAudit::class;
    }
}
