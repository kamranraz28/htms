<?php

namespace App\Http\Controllers\Banquet;

use App\Http\Controllers\Controller;
use App\Models\EventResource;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class EventResourceController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', EventResource::class);

        return $this->renderInertia('Banquet/Resources/Index', [
            'resources' => EventResource::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', EventResource::class);

        return $this->renderInertia('Banquet/Resources/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', EventResource::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:event_resources,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'resource_type' => 'required|in:audio_visual,furniture,catering_equipment,decoration,lighting,stage,other',
            'quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        EventResource::create($validated);

        return $this->redirectRoute('banquet.resources.index', 'Resource created successfully');
    }

    public function edit(int $id): Response
    {
        $resource = EventResource::findOrFail($id);
        $this->authorize('update', $resource);

        return $this->renderInertia('Banquet/Resources/Edit', [
            'resource' => $resource,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $resource = EventResource::findOrFail($id);
        $this->authorize('update', $resource);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:event_resources,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'resource_type' => 'required|in:audio_visual,furniture,catering_equipment,decoration,lighting,stage,other',
            'quantity' => 'required|integer|min:0',
            'available_quantity' => 'required|integer|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $resource->update($validated);

        return $this->redirectRoute('banquet.resources.index', 'Resource updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $resource = EventResource::findOrFail($id);
        $this->authorize('delete', $resource);
        $resource->delete();

        return $this->redirectRoute('banquet.resources.index', 'Resource deleted successfully');
    }
}
