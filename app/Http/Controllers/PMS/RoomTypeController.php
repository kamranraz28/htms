<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Models\RoomType;
use App\Repositories\PropertyRepository;
use App\Repositories\RoomCategoryRepository;
use App\Repositories\RoomTypeRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RoomTypeController extends Controller
{
    public function __construct(
        protected RoomTypeRepository $roomTypeRepo,
        protected PropertyRepository $propertyRepo,
        protected RoomCategoryRepository $roomCategoryRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RoomType::class);

        return $this->renderInertia('PMS/RoomTypes/Index', [
            'roomTypes' => $this->roomTypeRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RoomType::class);

        return $this->renderInertia('PMS/RoomTypes/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomCategories' => $this->roomCategoryRepo->all(),
        ]);
    }

    public function store(StoreRoomTypeRequest $request): RedirectResponse
    {
        $this->roomTypeRepo->create($request->validated());

        return $this->redirectRoute('pms.room-types.index', 'Room type created successfully');
    }

    public function show(int $id): Response
    {
        $roomType = $this->roomTypeRepo->findOrFail($id);
        $this->authorize('view', $roomType);

        return $this->renderInertia('PMS/RoomTypes/Show', [
            'roomType' => $roomType->load('property', 'roomCategory', 'rooms'),
        ]);
    }

    public function edit(int $id): Response
    {
        $roomType = $this->roomTypeRepo->findOrFail($id);
        $this->authorize('update', $roomType);

        return $this->renderInertia('PMS/RoomTypes/Edit', [
            'roomType' => $roomType,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomCategories' => $this->roomCategoryRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $roomType = $this->roomTypeRepo->findOrFail($id);
        $this->authorize('update', $roomType);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'room_category_id' => 'nullable|exists:room_categories,id',
            'code' => 'required|string|max:50|unique:room_types,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_adults' => 'required|integer|min:1',
            'max_children' => 'required|integer|min:0',
            'max_occupancy' => 'required|integer|min:1',
            'size_sqft' => 'nullable|numeric|min:0',
            'bed_configuration' => 'nullable|string|max:255',
            'amenities' => 'nullable|array',
            'photos' => 'nullable|array',
            'base_price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $this->roomTypeRepo->update($id, $validated);

        return $this->redirectRoute('pms.room-types.index', 'Room type updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $roomType = $this->roomTypeRepo->findOrFail($id);
        $this->authorize('delete', $roomType);
        $this->roomTypeRepo->delete($id);

        return $this->redirectRoute('pms.room-types.index', 'Room type deleted successfully');
    }
}
