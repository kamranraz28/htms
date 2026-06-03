<?php

namespace App\Repositories;

use App\Models\EmailTemplate;

class EmailTemplateRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return EmailTemplate::class;
    }
}
