<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class DriverController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Driver::class);

        return $this->renderInertia('Transport/Drivers/Index', [
            'drivers' => Driver::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Driver::class);

        return $this->renderInertia('Transport/Drivers/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Driver::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'employee_id' => 'nullable|exists:employees,id',
            'license_number' => 'required|string|max:100|unique:drivers,license_number',
            'license_expiry' => 'required|date',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        Driver::create($validated);

        return $this->redirectRoute('transport.drivers.index', 'Driver created successfully');
    }

    public function edit(int $id): Response
    {
        $driver = Driver::findOrFail($id);
        $this->authorize('update', $driver);

        return $this->renderInertia('Transport/Drivers/Edit', [
            'driver' => $driver,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $driver = Driver::findOrFail($id);
        $this->authorize('update', $driver);
        $validated = $request->validate([
            'license_number' => 'required|string|max:100|unique:drivers,license_number,' . $id,
            'license_expiry' => 'required|date',
            'is_available' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $driver->update($validated);

        return $this->redirectRoute('transport.drivers.index', 'Driver updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $driver = Driver::findOrFail($id);
        $this->authorize('delete', $driver);
        $driver->delete();

        return $this->redirectRoute('transport.drivers.index', 'Driver deleted successfully');
    }
}
