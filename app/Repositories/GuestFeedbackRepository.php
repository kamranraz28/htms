<?php

namespace App\Repositories;

use App\Models\GuestFeedback;

class GuestFeedbackRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return GuestFeedback::class;
    }

    public function findByGuest($guestId)
    {
        return $this->model->where('guest_id', $guestId)->get();
    }

    public function findByProperty($propertyId)
    {
        return $this->model->where('property_id', $propertyId)->get();
    }

    public function getRecentFeedback($propertyId, $limit = 20)
    {
        return $this->model->where('property_id', $propertyId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
