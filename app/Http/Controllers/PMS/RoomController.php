<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use App\Repositories\BuildingRepository;
use App\Repositories\FloorRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\RoomRepository;
use App\Repositories\RoomTypeRepository;
use App\Services\PropertyManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RoomController extends Controller
{
    public function __construct(
        protected RoomRepository $roomRepo,
        protected RoomTypeRepository $roomTypeRepo,
        protected PropertyRepository $propertyRepo,
        protected BuildingRepository $buildingRepo,
        protected FloorRepository $floorRepo,
        protected PropertyManagementService $propertyMgmtService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Room::class);

        return $this->renderInertia('PMS/Rooms/Index', [
            'rooms' => $this->roomRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
            'statusSummary' => $this->propertyMgmtService->getRoomStatusSummary(request('property_id')),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Room::class);

        return $this->renderInertia('PMS/Rooms/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomTypes' => $this->roomTypeRepo->all(),
            'buildings' => $this->buildingRepo->all(),
            'floors' => $this->floorRepo->all(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $this->roomRepo->create($request->validated());

        return $this->redirectRoute('pms.rooms.index', 'Room created successfully');
    }

    public function show(int $id): Response
    {
        $room = $this->roomRepo->findOrFail($id);
        $this->authorize('view', $room);

        return $this->renderInertia('PMS/Rooms/Show', [
            'room' => $room->load('property', 'branch', 'building', 'floor', 'roomType', 'housekeepingTasks', 'maintenances'),
        ]);
    }

    public function edit(int $id): Response
    {
        $room = $this->roomRepo->findOrFail($id);
        $this->authorize('update', $room);

        return $this->renderInertia('PMS/Rooms/Edit', [
            'room' => $room,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomTypes' => $this->roomTypeRepo->all(),
            'buildings' => $this->buildingRepo->all(),
            'floors' => $this->floorRepo->all(),
        ]);
    }

    public function update(UpdateRoomRequest $request, int $id): RedirectResponse
    {
        $this->roomRepo->update($id, $request->validated());

        return $this->redirectRoute('pms.rooms.index', 'Room updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $room = $this->roomRepo->findOrFail($id);
        $this->authorize('delete', $room);
        $this->roomRepo->delete($id);

        return $this->redirectRoute('pms.rooms.index', 'Room deleted successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $room = $this->roomRepo->findOrFail($id);
        $this->authorize('update', $room);
        $validated = $request->validate(['status' => 'required|in:available,occupied,maintenance,housekeeping,reserved,out_of_order']);

        $room->update(['status' => $validated['status']]);

        return $this->redirectBack('Room status updated');
    }

    public function scheduleMaintenance(Request $request, int $id): RedirectResponse
    {
        $room = $this->roomRepo->findOrFail($id);
        $this->authorize('update', $room);
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $room->maintenances()->create($validated);
        $room->update(['status' => 'maintenance']);

        return $this->redirectBack('Maintenance scheduled');
    }
}
