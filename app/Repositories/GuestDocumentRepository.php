<?php

namespace App\Repositories;

use App\Models\GuestDocument;

class GuestDocumentRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return GuestDocument::class;
    }
}
