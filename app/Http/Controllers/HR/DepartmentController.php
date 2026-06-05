<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Repositories\BranchRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class DepartmentController extends Controller
{
    public function __construct(
        protected DepartmentRepository $deptRepo,
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-departments');

        return $this->renderInertia('HR/Departments/Index', [
            'departments' => $this->deptRepo->paginate($this->getPerPage(), withCount: ['employees']),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-departments');

        return $this->renderInertia('HR/Departments/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-departments');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:departments,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $this->deptRepo->create($validated);

        return $this->redirectRoute('hr.departments.index', 'Department created successfully');
    }

    public function edit(int $id): Response
    {
        $department = $this->deptRepo->findOrFail($id);
        $this->authorize('manage-departments');

        return $this->renderInertia('HR/Departments/Edit', [
            'department' => $department,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $department = $this->deptRepo->findOrFail($id);
        $this->authorize('manage-departments');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:departments,code,' . $id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $this->deptRepo->update($id, $validated);

        return $this->redirectRoute('hr.departments.index', 'Department updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $department = $this->deptRepo->findOrFail($id);
        $this->authorize('manage-departments');
        $this->deptRepo->delete($id);

        return $this->redirectRoute('hr.departments.index', 'Department deleted successfully');
    }
}
