<?php

namespace App\Services;

use App\Repositories\CampaignRepository;
use App\Repositories\GuestRepository;

class CRMMarketingService extends BaseService
{
    public function __construct(
        protected CampaignRepository $campaignRepo,
        protected GuestRepository $guestRepo,
    ) {}

    public function createCampaign(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $campaign = $this->campaignRepo->create([
                'name'          => $data['name'],
                'type'          => $data['type'],
                'subject'       => $data['subject'] ?? null,
                'content'       => $data['content'],
                'target_segment' => $data['target_segment'] ?? 'all',
                'status'        => 'draft',
                'scheduled_at'  => $data['scheduled_at'] ?? null,
                'property_id'   => $data['property_id'] ?? null,
                'created_by'    => auth()->id(),
            ]);
            return $this->success($campaign, 'Campaign created');
        });
    }

    public function sendCampaign($campaignId): array
    {
        return $this->tryCatch(function () use ($campaignId) {
            $campaign = $this->campaignRepo->update($campaignId, ['status' => 'sending']);

            $guests = $this->guestRepo->all()->where('is_blacklisted', false);
            $sent   = 0;

            foreach ($guests as $guest) {
                if ($guest->email) {
                    // Mail::to($guest->email)->send(new CampaignMail($campaign));
                    $sent++;
                }
            }

            $campaign->update([
                'status'      => 'sent',
                'sent_at'     => now(),
                'recipient_count' => $sent,
            ]);

            return $this->success($campaign->fresh(), 'Campaign sent to ' . $sent . ' recipients');
        });
    }

    public function getGuestSegments(): array
    {
        return $this->tryCatch(function () {
            $guests = $this->guestRepo->all();

            return $this->success([
                'all'              => $guests->count(),
                'vip'              => $guests->where('is_vip', true)->count(),
                'blacklisted'      => $guests->where('is_blacklisted', true)->count(),
                'with_email'       => $guests->whereNotNull('email')->count(),
                'with_phone'       => $guests->whereNotNull('phone')->count(),
                'recent_stays'     => $guests->filter(fn($g) => $g->reservations()->where('created_at', '>=', now()->subMonth())->exists())->count(),
            ]);
        });
    }

    public function manageLoyaltyPoints($guestId, $points, $type, $reference): array
    {
        return $this->tryCatch(function () use ($guestId, $points, $type, $reference) {
            $guest = $this->guestRepo->findOrFail($guestId);

            $transaction = $guest->loyaltyTransactions()->create([
                'points'     => $type === 'earn' ? $points : -$points,
                'type'       => $type,
                'reference'  => $reference,
                'balance'    => ($guest->loyalty_points ?? 0) + ($type === 'earn' ? $points : -$points),
            ]);

            $newBalance = ($guest->loyalty_points ?? 0) + ($type === 'earn' ? $points : -$points);
            $guest->update(['loyalty_points' => max(0, $newBalance)]);

            return $this->success($transaction, ($type === 'earn' ? 'Points earned' : 'Points redeemed') . ' successfully');
        });
    }
}
