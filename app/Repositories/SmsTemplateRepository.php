<?php

namespace App\Repositories;

use App\Models\SmsTemplate;

class SmsTemplateRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return SmsTemplate::class;
    }
}
