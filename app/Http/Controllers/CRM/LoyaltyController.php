<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyTier;
use App\Repositories\PropertyRepository;
use App\Services\CRMMarketingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class LoyaltyController extends Controller
{
    public function __construct(
        protected CRMMarketingService $crmService,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function tiers(): Response
    {
        $this->authorize('viewLoyaltyProgram');

        return $this->renderInertia('CRM/Loyalty/Tiers', [
            'tiers' => LoyaltyTier::with('property')->orderBy('min_points')->get(),
        ]);
    }

    public function storeTier(Request $request): RedirectResponse
    {
        $this->authorize('manageLoyaltyProgram');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'min_points' => 'required|integer|min:0',
            'max_points' => 'nullable|integer|min:0|gt:min_points',
            'benefits' => 'nullable|array',
            'benefits.*' => 'string',
            'multiplier' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        LoyaltyTier::create($validated);

        return $this->redirectRoute('crm.loyalty.tiers', 'Loyalty tier created successfully');
    }

    public function updateTier(Request $request, int $id): RedirectResponse
    {
        $this->authorize('manageLoyaltyProgram');
        $tier = LoyaltyTier::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_points' => 'required|integer|min:0',
            'max_points' => 'nullable|integer|min:0|gt:min_points',
            'benefits' => 'nullable|array',
            'multiplier' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $tier->update($validated);

        return $this->redirectBack('Tier updated');
    }

    public function points(): Response
    {
        $this->authorize('viewLoyaltyProgram');

        return $this->renderInertia('CRM/Loyalty/Points', [
            'points' => LoyaltyPoint::with('guest', 'tier')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
        ]);
    }

    public function awardPoints(Request $request): RedirectResponse
    {
        $this->authorize('manageLoyaltyProgram');
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'points' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
        ]);

        $this->crmService->awardPoints($validated['guest_id'], $validated['points'], $validated['reason']);

        return $this->redirectBack('Points awarded');
    }

    public function redeemPoints(Request $request): RedirectResponse
    {
        $this->authorize('manageLoyaltyProgram');
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'points' => 'required|integer|min:1',
            'redeemed_for' => 'required|string|max:255',
        ]);

        $this->crmService->redeemPoints($validated['guest_id'], $validated['points'], $validated['redeemed_for']);

        return $this->redirectBack('Points redeemed');
    }
}
