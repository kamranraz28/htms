<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Repositories\OutletRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TableController extends Controller
{
    public function __construct(protected OutletRepository $outletRepo) {}

    public function index(): Response
    {
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/Tables/Index', [
            'tables' => Table::with('outlet')->orderBy('created_at', 'desc')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/Tables/Create', [
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-tables');
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'table_number' => 'required|string|max:20',
            'capacity' => 'required|integer|min:1',
            'min_capacity' => 'nullable|integer|min:1',
            'shape' => 'nullable|in:round,square,rectangle,booth',
            'location' => 'nullable|string|max:255',
            'is_smoking' => 'boolean',
            'is_available' => 'boolean',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        Table::create($validated);

        return $this->redirectRoute('restaurant.tables.index', 'Table created successfully');
    }

    public function edit(int $id): Response
    {
        $table = Table::findOrFail($id);
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/Tables/Edit', [
            'table' => $table,
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $table = Table::findOrFail($id);
        $this->authorize('manage-tables');
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'table_number' => 'required|string|max:20',
            'capacity' => 'required|integer|min:1',
            'min_capacity' => 'nullable|integer|min:1',
            'shape' => 'nullable|in:round,square,rectangle,booth',
            'location' => 'nullable|string|max:255',
            'is_smoking' => 'boolean',
            'is_available' => 'boolean',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $table->update($validated);

        return $this->redirectRoute('restaurant.tables.index', 'Table updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $table = Table::findOrFail($id);
        $this->authorize('manage-tables');
        $validated = $request->validate(['is_available' => 'required|boolean']);

        $table->update($validated);

        return $this->redirectBack('Table status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $table = Table::findOrFail($id);
        $this->authorize('manage-tables');
        $table->delete();

        return $this->redirectRoute('restaurant.tables.index', 'Table deleted successfully');
    }
}
