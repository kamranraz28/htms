<?php

namespace App\Http\Controllers\Recreation;

use App\Http\Controllers\Controller;
use App\Models\RecreationActivity;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RecreationActivityController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RecreationActivity::class);

        return $this->renderInertia('Recreation/Activities/Index', [
            'activities' => RecreationActivity::with('property')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RecreationActivity::class);

        return $this->renderInertia('Recreation/Activities/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', RecreationActivity::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:recreation_activities,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:spa,gym,pool,sports,entertainment,workshop,tour,kids,wellness,other',
            'duration_minutes' => 'nullable|integer|min:1',
            'capacity' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'age_restriction' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        RecreationActivity::create($validated);

        return $this->redirectRoute('recreation.activities.index', 'Activity created successfully');
    }

    public function edit(int $id): Response
    {
        $activity = RecreationActivity::findOrFail($id);
        $this->authorize('update', $activity);

        return $this->renderInertia('Recreation/Activities/Edit', [
            'activity' => $activity,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $activity = RecreationActivity::findOrFail($id);
        $this->authorize('update', $activity);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:recreation_activities,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:spa,gym,pool,sports,entertainment,workshop,tour,kids,wellness,other',
            'duration_minutes' => 'nullable|integer|min:1',
            'capacity' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'age_restriction' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $activity->update($validated);

        return $this->redirectRoute('recreation.activities.index', 'Activity updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $activity = RecreationActivity::findOrFail($id);
        $this->authorize('delete', $activity);
        $activity->delete();

        return $this->redirectRoute('recreation.activities.index', 'Activity deleted successfully');
    }
}
