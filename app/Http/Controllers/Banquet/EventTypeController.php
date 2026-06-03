<?php

namespace App\Http\Controllers\Banquet;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class EventTypeController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', EventType::class);

        return $this->renderInertia('Banquet/EventTypes/Index', [
            'eventTypes' => EventType::paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', EventType::class);

        return $this->renderInertia('Banquet/EventTypes/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', EventType::class);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:event_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        EventType::create($validated);

        return $this->redirectRoute('banquet.event-types.index', 'Event type created successfully');
    }

    public function edit(int $id): Response
    {
        $eventType = EventType::findOrFail($id);
        $this->authorize('update', $eventType);

        return $this->renderInertia('Banquet/EventTypes/Edit', ['eventType' => $eventType]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $eventType = EventType::findOrFail($id);
        $this->authorize('update', $eventType);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:event_types,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $eventType->update($validated);

        return $this->redirectRoute('banquet.event-types.index', 'Event type updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $eventType = EventType::findOrFail($id);
        $this->authorize('delete', $eventType);
        $eventType->delete();

        return $this->redirectRoute('banquet.event-types.index', 'Event type deleted successfully');
    }
}
