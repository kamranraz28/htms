<?php

namespace App\Repositories;

use App\Interfaces\GuestRepositoryInterface;
use App\Models\Guest;

class GuestRepository extends BaseRepository implements GuestRepositoryInterface
{
    protected function getModelClass(): string
    {
        return Guest::class;
    }

    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function findByIdentityDocument($documentType, $documentNumber)
    {
        return $this->model->whereHas('identityDocuments', function ($q) use ($documentType, $documentNumber) {
            $q->where('document_type', $documentType)
              ->where('document_number', $documentNumber);
        })->first();
    }

    public function getGuestHistory($guestId)
    {
        return $this->model->with(['reservations.rooms', 'reservations.payments'])->findOrFail($guestId);
    }
}
