<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Repositories\DepartmentRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class DesignationController extends Controller
{
    public function __construct(protected DepartmentRepository $deptRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Designation::class);

        return $this->renderInertia('HR/Designations/Index', [
            'designations' => Designation::with('department')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Designation::class);

        return $this->renderInertia('HR/Designations/Create', [
            'departments' => $this->deptRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Designation::class);
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'required|string|max:50|unique:designations,code',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Designation::create($validated);

        return $this->redirectRoute('hr.designations.index', 'Designation created successfully');
    }

    public function edit(int $id): Response
    {
        $designation = Designation::findOrFail($id);
        $this->authorize('update', $designation);

        return $this->renderInertia('HR/Designations/Edit', [
            'designation' => $designation,
            'departments' => $this->deptRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $designation = Designation::findOrFail($id);
        $this->authorize('update', $designation);
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'required|string|max:50|unique:designations,code,' . $id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $designation->update($validated);

        return $this->redirectRoute('hr.designations.index', 'Designation updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $designation = Designation::findOrFail($id);
        $this->authorize('delete', $designation);
        $designation->delete();

        return $this->redirectRoute('hr.designations.index', 'Designation deleted successfully');
    }
}
