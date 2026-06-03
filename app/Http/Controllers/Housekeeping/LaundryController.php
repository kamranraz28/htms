<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\LaundryItem;
use App\Repositories\LaundryItemRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class LaundryController extends Controller
{
    public function __construct(protected LaundryItemRepository $laundryRepo) {}

    public function index(): Response
    {
        $this->authorize('manage-laundry');

        return $this->renderInertia('Housekeeping/Laundry/Index', [
            'laundry' => $this->laundryRepo->paginate($this->getPerPage())->through(fn ($item) => $item->load('room', 'guest')),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-laundry');

        return $this->renderInertia('Housekeeping/Laundry/Create', [
            'rooms' => \App\Models\Room::with('roomType')->get(),
            'properties' => \App\Models\Property::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-laundry');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'guest_id' => 'nullable|exists:guests,id',
            'room_id' => 'nullable|exists:rooms,id',
            'item_type' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'service_type' => 'required|in:wash,dry_clean,iron,dry_wash,press_only',
            'total_charge' => 'required|numeric|min:0',
            'received_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,picked_up,processing,ready,delivered,cancelled',
        ]);

        $this->laundryRepo->create($validated);

        return $this->redirectRoute('housekeeping.laundry.index', 'Laundry item created successfully');
    }

    public function edit(int $id): Response
    {
        $item = $this->laundryRepo->findOrFail($id);
        $this->authorize('manage-laundry');

        return $this->renderInertia('Housekeeping/Laundry/Edit', [
            'item' => $item,
            'rooms' => \App\Models\Room::with('roomType')->get(),
            'properties' => \App\Models\Property::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->laundryRepo->findOrFail($id);
        $this->authorize('manage-laundry');
        $validated = $request->validate([
            'item_type' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'service_type' => 'required|in:wash,dry_clean,iron,dry_wash,press_only',
            'total_charge' => 'required|numeric|min:0',
            'received_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,picked_up,processing,ready,delivered,cancelled',
        ]);

        $this->laundryRepo->update($id, $validated);

        return $this->redirectRoute('housekeeping.laundry.index', 'Laundry item updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $item = $this->laundryRepo->findOrFail($id);
        $this->authorize('manage-laundry');
        $validated = $request->validate(['status' => 'required|in:pending,picked_up,processing,ready,delivered,cancelled']);

        $this->laundryRepo->update($id, $validated);

        return $this->redirectBack("Status updated to {$validated['status']}");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->laundryRepo->findOrFail($id);
        $this->authorize('manage-laundry');
        $this->laundryRepo->delete($id);

        return $this->redirectRoute('housekeeping.laundry.index', 'Laundry item deleted successfully');
    }
}
