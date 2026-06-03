<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PromoCodeController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', PromoCode::class);

        return $this->renderInertia('PMS/PromoCodes/Index', [
            'promoCodes' => PromoCode::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', PromoCode::class);

        return $this->renderInertia('PMS/PromoCodes/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', PromoCode::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:promo_codes,code',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_booking_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
            'is_active' => 'boolean',
        ]);

        PromoCode::create($validated);

        return $this->redirectRoute('pms.promo-codes.index', 'Promo code created successfully');
    }

    public function edit(int $id): Response
    {
        $promoCode = PromoCode::findOrFail($id);
        $this->authorize('update', $promoCode);

        return $this->renderInertia('PMS/PromoCodes/Edit', [
            'promoCode' => $promoCode,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $promoCode = PromoCode::findOrFail($id);
        $this->authorize('update', $promoCode);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:promo_codes,code,' . $id,
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_booking_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
            'is_active' => 'boolean',
        ]);

        $promoCode->update($validated);

        return $this->redirectRoute('pms.promo-codes.index', 'Promo code updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $promoCode = PromoCode::findOrFail($id);
        $this->authorize('delete', $promoCode);
        $promoCode->delete();

        return $this->redirectRoute('pms.promo-codes.index', 'Promo code deleted successfully');
    }
}
