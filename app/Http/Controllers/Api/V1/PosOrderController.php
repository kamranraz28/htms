<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PosOrderResource;
use App\Models\PosOrder;
use App\Services\RestaurantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PosOrderController extends Controller
{
    public function __construct(protected RestaurantService $restaurantService) {}

    public function index(): JsonResponse
    {
        $orders = PosOrder::with('outlet', 'posOrderItems.menuItem', 'posPayments')
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 15));

        return $this->jsonSuccess(PosOrderResource::collection($orders));
    }

    public function show(int $id): JsonResponse
    {
        $order = PosOrder::with('outlet', 'table', 'guest', 'posOrderItems.menuItem', 'posPayments', 'kots')
            ->findOrFail($id);

        return $this->jsonSuccess(new PosOrderResource($order));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'property_id' => 'required|exists:properties,id',
            'table_id' => 'nullable|exists:tables,id',
            'guest_id' => 'nullable|exists:guests,id',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ]);

        $result = $this->restaurantService->createOrder($validated);

        if (!$result['success']) {
            return $this->jsonError($result['message'], null, 422);
        }

        return $this->jsonSuccess(new PosOrderResource($result['data']), 'Order created', 201);
    }
}
