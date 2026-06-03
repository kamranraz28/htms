<?php

namespace App\Interfaces;

interface GuestRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail($email);
    public function findByIdentityDocument($documentType, $documentNumber);
    public function getGuestHistory($guestId);
}
