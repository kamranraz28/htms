<?php

namespace App\Http\Controllers\Banquet;

use App\Http\Controllers\Controller;
use App\Models\BanquetHall;
use App\Repositories\BanquetHallRepository;
use App\Repositories\BranchRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class BanquetHallController extends Controller
{
    public function __construct(
        protected BanquetHallRepository $hallRepo,
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', BanquetHall::class);

        return $this->renderInertia('Banquet/Halls/Index', [
            'halls' => $this->hallRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', BanquetHall::class);

        return $this->renderInertia('Banquet/Halls/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', BanquetHall::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:banquet_halls,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'banquet_capacity' => 'nullable|integer|min:1',
            'conference_capacity' => 'nullable|integer|min:1',
            'classroom_capacity' => 'nullable|integer|min:1',
            'u_shape_capacity' => 'nullable|integer|min:1',
            'cocktail_capacity' => 'nullable|integer|min:1',
            'floor' => 'nullable|string|max:100',
            'size_sqft' => 'nullable|numeric|min:0',
            'rental_price' => 'nullable|numeric|min:0',
            'half_day_price' => 'nullable|numeric|min:0',
            'full_day_price' => 'nullable|numeric|min:0',
            'amenities' => 'nullable|array',
            'photos' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $this->hallRepo->create($validated);

        return $this->redirectRoute('banquet.halls.index', 'Banquet hall created successfully');
    }

    public function show(int $id): Response
    {
        $hall = $this->hallRepo->findOrFail($id);
        $this->authorize('view', $hall);

        return $this->renderInertia('Banquet/Halls/Show', [
            'hall' => $hall->load('property', 'branch', 'eventBookings'),
        ]);
    }

    public function edit(int $id): Response
    {
        $hall = $this->hallRepo->findOrFail($id);
        $this->authorize('update', $hall);

        return $this->renderInertia('Banquet/Halls/Edit', [
            'hall' => $hall,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $hall = $this->hallRepo->findOrFail($id);
        $this->authorize('update', $hall);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:banquet_halls,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'banquet_capacity' => 'nullable|integer|min:1',
            'conference_capacity' => 'nullable|integer|min:1',
            'classroom_capacity' => 'nullable|integer|min:1',
            'u_shape_capacity' => 'nullable|integer|min:1',
            'cocktail_capacity' => 'nullable|integer|min:1',
            'floor' => 'nullable|string|max:100',
            'size_sqft' => 'nullable|numeric|min:0',
            'rental_price' => 'nullable|numeric|min:0',
            'half_day_price' => 'nullable|numeric|min:0',
            'full_day_price' => 'nullable|numeric|min:0',
            'amenities' => 'nullable|array',
            'photos' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $this->hallRepo->update($id, $validated);

        return $this->redirectRoute('banquet.halls.index', 'Hall updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $hall = $this->hallRepo->findOrFail($id);
        $this->authorize('delete', $hall);
        $this->hallRepo->delete($id);

        return $this->redirectRoute('banquet.halls.index', 'Hall deleted successfully');
    }
}
