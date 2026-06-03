<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\BedType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class BedTypeController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', BedType::class);

        return $this->renderInertia('PMS/BedTypes/Index', [
            'bedTypes' => BedType::paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', BedType::class);

        return $this->renderInertia('PMS/BedTypes/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', BedType::class);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:bed_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'dimensions' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        BedType::create($validated);

        return $this->redirectRoute('pms.bed-types.index', 'Bed type created successfully');
    }

    public function edit(int $id): Response
    {
        $bedType = BedType::findOrFail($id);
        $this->authorize('update', $bedType);

        return $this->renderInertia('PMS/BedTypes/Edit', ['bedType' => $bedType]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $bedType = BedType::findOrFail($id);
        $this->authorize('update', $bedType);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:bed_types,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'dimensions' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $bedType->update($validated);

        return $this->redirectRoute('pms.bed-types.index', 'Bed type updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $bedType = BedType::findOrFail($id);
        $this->authorize('delete', $bedType);
        $bedType->delete();

        return $this->redirectRoute('pms.bed-types.index', 'Bed type deleted successfully');
    }
}
