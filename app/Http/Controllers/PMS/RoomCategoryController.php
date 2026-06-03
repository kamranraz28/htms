<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\RoomCategory;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RoomCategoryController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RoomCategory::class);

        return $this->renderInertia('PMS/RoomCategories/Index', [
            'roomCategories' => RoomCategory::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RoomCategory::class);

        return $this->renderInertia('PMS/RoomCategories/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', RoomCategory::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:room_categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        RoomCategory::create($validated);

        return $this->redirectRoute('pms.room-categories.index', 'Room category created successfully');
    }

    public function edit(int $id): Response
    {
        $roomCategory = RoomCategory::findOrFail($id);
        $this->authorize('update', $roomCategory);

        return $this->renderInertia('PMS/RoomCategories/Edit', [
            'roomCategory' => $roomCategory,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $roomCategory = RoomCategory::findOrFail($id);
        $this->authorize('update', $roomCategory);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:room_categories,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $roomCategory->update($validated);

        return $this->redirectRoute('pms.room-categories.index', 'Room category updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $roomCategory = RoomCategory::findOrFail($id);
        $this->authorize('delete', $roomCategory);
        $roomCategory->delete();

        return $this->redirectRoute('pms.room-categories.index', 'Room category deleted successfully');
    }
}
