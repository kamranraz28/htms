<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\KOT;
use App\Models\KOTItem;
use App\Repositories\KOTRepository;
use App\Repositories\OutletRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class KOTController extends Controller
{
    public function __construct(
        protected KOTRepository $kotRepo,
        protected OutletRepository $outletRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', KOT::class);

        return $this->renderInertia('Restaurant/KOTs/Index', [
            'kots' => KOT::with('outlet', 'posOrder', 'items.menuItem')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', KOT::class);

        return $this->renderInertia('Restaurant/KOTs/Create', [
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', KOT::class);
        $validated = $request->validate([
            'pos_order_id' => 'required|exists:pos_orders,id',
            'outlet_id' => 'required|exists:outlets,id',
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $kot = KOT::create([
            'pos_order_id' => $validated['pos_order_id'],
            'outlet_id' => $validated['outlet_id'],
            'property_id' => $validated['property_id'],
            'branch_id' => $validated['branch_id'],
            'kot_number' => 'KOT-' . strtoupper(uniqid()),
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        foreach ($validated['items'] as $item) {
            $kot->items()->create($item);
        }

        return $this->redirectRoute('restaurant.kots.index', 'KOT created successfully');
    }

    public function show(int $id): Response
    {
        $kot = KOT::with('outlet', 'posOrder', 'items.menuItem')->findOrFail($id);
        $this->authorize('view', $kot);

        return $this->renderInertia('Restaurant/KOTs/Show', ['kot' => $kot]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $kot = KOT::findOrFail($id);
        $this->authorize('update', $kot);
        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,cancelled',
        ]);

        $kot->update($validated);

        return $this->redirectBack("KOT status updated to {$validated['status']}");
    }

    public function updateItemStatus(Request $request, int $kotId, int $itemId): RedirectResponse
    {
        $kot = KOT::findOrFail($kotId);
        $this->authorize('update', $kot);
        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,cancelled',
        ]);

        KOTItem::findOrFail($itemId)->update($validated);

        return $this->redirectBack('Item status updated');
    }

    public function print(int $id): \Illuminate\Http\JsonResponse
    {
        $kot = KOT::with('items.menuItem', 'outlet')->findOrFail($id);

        return response()->json(['kot' => $kot]);
    }
}
