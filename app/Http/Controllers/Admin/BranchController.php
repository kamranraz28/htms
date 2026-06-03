<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBranchRequest;
use App\Models\Branch;
use App\Repositories\BranchRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class BranchController extends Controller
{
    public function __construct(
        protected BranchRepository $branchRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Branch::class);

        return $this->renderInertia('Admin/Branches/Index', [
            'branches' => $this->branchRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Branch::class);

        return $this->renderInertia('Admin/Branches/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        $this->branchRepo->create($request->validated());

        return $this->redirectRoute('admin.branches.index', 'Branch created successfully');
    }

    public function show(int $id): Response
    {
        $branch = $this->branchRepo->findOrFail($id);
        $this->authorize('view', $branch);

        return $this->renderInertia('Admin/Branches/Show', [
            'branch' => $branch->load('property', 'buildings', 'departments'),
        ]);
    }

    public function edit(int $id): Response
    {
        $branch = $this->branchRepo->findOrFail($id);
        $this->authorize('update', $branch);

        return $this->renderInertia('Admin/Branches/Edit', [
            'branch' => $branch,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $branch = $this->branchRepo->findOrFail($id);
        $this->authorize('update', $branch);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:branches,code,' . $id,
            'name' => 'required|string|max:255',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:active,inactive',
            'settings' => 'nullable|json',
        ]);

        $this->branchRepo->update($id, $validated);

        return $this->redirectRoute('admin.branches.index', 'Branch updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $branch = $this->branchRepo->findOrFail($id);
        $this->authorize('delete', $branch);
        $this->branchRepo->delete($id);

        return $this->redirectRoute('admin.branches.index', 'Branch deleted successfully');
    }
}
