<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Repositories\PropertyRepository;
use App\Repositories\VehicleRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class VehicleController extends Controller
{
    public function __construct(
        protected VehicleRepository $vehicleRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Vehicle::class);

        return $this->renderInertia('Transport/Vehicles/Index', [
            'vehicles' => $this->vehicleRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Vehicle::class);

        return $this->renderInertia('Transport/Vehicles/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Vehicle::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number',
            'vehicle_type' => 'required|in:car,van,bus,limo,shuttle,other',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'nullable|integer|min:1990|max:2030',
            'color' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1',
            'fuel_type' => 'nullable|in:petrol,diesel,electric,hybrid,cng',
            'mileage' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date',
            'per_km_rate' => 'nullable|numeric|min:0',
            'per_hour_rate' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $this->vehicleRepo->create($validated);

        return $this->redirectRoute('transport.vehicles.index', 'Vehicle created successfully');
    }

    public function edit(int $id): Response
    {
        $vehicle = $this->vehicleRepo->findOrFail($id);
        $this->authorize('update', $vehicle);

        return $this->renderInertia('Transport/Vehicles/Edit', [
            'vehicle' => $vehicle,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $vehicle = $this->vehicleRepo->findOrFail($id);
        $this->authorize('update', $vehicle);
        $validated = $request->validate([
            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number,' . $id,
            'vehicle_type' => 'required|in:car,van,bus,limo,shuttle,other',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'nullable|integer|min:1990|max:2030',
            'color' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1',
            'fuel_type' => 'nullable|in:petrol,diesel,electric,hybrid,cng',
            'mileage' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date',
            'per_km_rate' => 'nullable|numeric|min:0',
            'per_hour_rate' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $this->vehicleRepo->update($id, $validated);

        return $this->redirectRoute('transport.vehicles.index', 'Vehicle updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $vehicle = $this->vehicleRepo->findOrFail($id);
        $this->authorize('delete', $vehicle);
        $this->vehicleRepo->delete($id);

        return $this->redirectRoute('transport.vehicles.index', 'Vehicle deleted successfully');
    }
}
