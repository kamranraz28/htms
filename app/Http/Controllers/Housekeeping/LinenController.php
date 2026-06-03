<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\LinenItem;
use App\Models\LinenTransaction;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class LinenController extends Controller
{
    public function index(): Response
    {
        $this->authorize('manage-linen');

        return $this->renderInertia('Housekeeping/Linen/Index', [
            'linen' => LinenItem::paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-linen');

        return $this->renderInertia('Housekeeping/Linen/Create', [
            'properties' => \App\Models\Property::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-linen');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'nullable|string|max:50|unique:linen_items,code',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:30',
            'quantity' => 'required|integer|min:0',
            'available' => 'nullable|integer|min:0',
            'damaged' => 'nullable|integer|min:0',
            'lost' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'replacement_cost' => 'nullable|numeric|min:0',
        ]);

        LinenItem::create($validated);

        return $this->redirectRoute('housekeeping.linen.index', 'Linen item created successfully');
    }

    public function edit(int $id): Response
    {
        $item = LinenItem::findOrFail($id);
        $this->authorize('manage-linen');

        return $this->renderInertia('Housekeeping/Linen/Edit', [
            'item' => $item,
            'properties' => \App\Models\Property::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = LinenItem::findOrFail($id);
        $this->authorize('manage-linen');
        $validated = $request->validate([
            'code' => 'nullable|string|max:50|unique:linen_items,code,' . $id,
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:30',
            'quantity' => 'required|integer|min:0',
            'available' => 'nullable|integer|min:0',
            'damaged' => 'nullable|integer|min:0',
            'lost' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'replacement_cost' => 'nullable|numeric|min:0',
        ]);

        $item->update($validated);

        return $this->redirectRoute('housekeeping.linen.index', 'Linen item updated successfully');
    }

    public function transactionIndex(int $itemId): Response
    {
        $item = LinenItem::findOrFail($itemId);
        $this->authorize('manage-linen');

        return $this->renderInertia('Housekeeping/Linen/Transactions', [
            'item' => $item,
            'transactions' => LinenTransaction::where('linen_item_id', $itemId)
                ->with('room', 'createdBy')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
        ]);
    }

    public function recordTransaction(Request $request, int $itemId): RedirectResponse
    {
        $item = LinenItem::findOrFail($itemId);
        $this->authorize('manage-linen');
        $validated = $request->validate([
            'room_id' => 'nullable|exists:rooms,id',
            'type' => 'required|in:issue,return,damage,loss,laundry_out,laundry_in,transfer',
            'quantity' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $validated['linen_item_id'] = $itemId;
        $validated['transaction_date'] = now();

        LinenTransaction::create($validated);

        $item->update(['quantity' => $item->quantity + $validated['quantity']]);

        return $this->redirectBack('Transaction recorded');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = LinenItem::findOrFail($id);
        $this->authorize('manage-linen');
        $item->delete();

        return $this->redirectRoute('housekeeping.linen.index', 'Linen item deleted successfully');
    }
}
