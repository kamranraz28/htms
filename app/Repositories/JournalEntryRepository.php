<?php

namespace App\Repositories;

use App\Models\JournalEntry;

class JournalEntryRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return JournalEntry::class;
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function findByDateRange($propertyId, $startDate, $endDate)
    {
        return $this->model->where('property_id', $propertyId)
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->get();
    }
}
