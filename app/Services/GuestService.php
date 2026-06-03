<?php

namespace App\Services;

use App\Repositories\GuestRepository;
use App\Repositories\ReservationRepository;

class GuestService extends BaseService
{
    public function __construct(
        protected GuestRepository $guestRepo,
        protected ReservationRepository $reservationRepo,
    ) {}

    public function registerGuest(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $guest = $this->guestRepo->create([
                'first_name'      => $data['first_name'],
                'last_name'       => $data['last_name'],
                'email'           => $data['email'] ?? null,
                'phone'           => $data['phone'],
                'country'         => $data['country'] ?? null,
                'city'            => $data['city'] ?? null,
                'address'         => $data['address'] ?? null,
                'date_of_birth'   => $data['date_of_birth'] ?? null,
                'nationality'     => $data['nationality'] ?? null,
                'preferences'     => $data['preferences'] ?? null,
                'is_blacklisted'  => false,
            ]);

            if (!empty($data['identity_documents'])) {
                $guest->identityDocuments()->createMany($data['identity_documents']);
            }

            return $this->success($guest, 'Guest registered successfully');
        });
    }

    public function getGuestHistory($guestId): array
    {
        return $this->tryCatch(function () use ($guestId) {
            $guest = $this->guestRepo->getGuestHistory($guestId);
            return $this->success($guest);
        });
    }

    public function mergeGuestProfiles($primaryId, $secondaryId): array
    {
        return $this->tryCatch(function () use ($primaryId, $secondaryId) {
            $primary   = $this->guestRepo->findOrFail($primaryId);
            $secondary = $this->guestRepo->findOrFail($secondaryId);

            $secondary->reservations()->update(['guest_id' => $primaryId]);
            $secondary->feedback()->update(['guest_id' => $primaryId]);
            $secondary->identityDocuments()->update(['guest_id' => $primaryId]);

            $secondary->delete();

            return $this->success($primary->fresh()->load('reservations', 'feedback', 'identityDocuments'), 'Profiles merged successfully');
        });
    }

    public function blacklistGuest($guestId, $reason): array
    {
        return $this->tryCatch(function () use ($guestId, $reason) {
            $guest = $this->guestRepo->update($guestId, [
                'is_blacklisted'   => true,
                'blacklist_reason' => $reason,
                'blacklisted_at'   => now(),
            ]);
            return $this->success($guest, 'Guest blacklisted successfully');
        });
    }
}
