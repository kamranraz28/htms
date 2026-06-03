<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\RoomPrice;
use App\Models\RoomType;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RoomPriceController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RoomPrice::class);

        return $this->renderInertia('PMS/RoomPrices/Index', [
            'roomPrices' => RoomPrice::with('roomType', 'property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RoomPrice::class);

        return $this->renderInertia('PMS/RoomPrices/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomTypes' => RoomType::where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', RoomPrice::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_type_id' => 'required|exists:room_types,id',
            'date' => 'required|date',
            'price' => 'required|numeric|min:0',
            'min_stay' => 'nullable|integer|min:1',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        RoomPrice::create($validated);

        return $this->redirectRoute('pms.room-prices.index', 'Room price created successfully');
    }

    public function edit(int $id): Response
    {
        $roomPrice = RoomPrice::findOrFail($id);
        $this->authorize('update', $roomPrice);

        return $this->renderInertia('PMS/RoomPrices/Edit', [
            'roomPrice' => $roomPrice,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'roomTypes' => RoomType::where('status', 'active')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $roomPrice = RoomPrice::findOrFail($id);
        $this->authorize('update', $roomPrice);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_type_id' => 'required|exists:room_types,id',
            'date' => 'required|date',
            'price' => 'required|numeric|min:0',
            'min_stay' => 'nullable|integer|min:1',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $roomPrice->update($validated);

        return $this->redirectRoute('pms.room-prices.index', 'Room price updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $roomPrice = RoomPrice::findOrFail($id);
        $this->authorize('delete', $roomPrice);
        $roomPrice->delete();

        return $this->redirectRoute('pms.room-prices.index', 'Room price deleted successfully');
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $this->authorize('update', RoomPrice::class);
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'price' => 'required|numeric|min:0',
            'apply_weekends' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $dates = \Carbon\CarbonPeriod::create($validated['start_date'], $validated['end_date']);
        foreach ($dates as $date) {
            if ($validated['apply_weekends'] && $date->isWeekday()) {
                continue;
            }
            RoomPrice::updateOrCreate(
                [
                    'property_id' => request('property_id'),
                    'room_type_id' => $validated['room_type_id'],
                    'date' => $date,
                ],
                ['price' => $validated['price'], 'notes' => $validated['notes'] ?? null]
            );
        }

        return $this->redirectBack('Room prices updated successfully');
    }
}
