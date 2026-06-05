<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\DepartmentRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function __construct(
        protected EmployeeRepository $employeeRepo,
        protected PropertyRepository $propertyRepo,
        protected DepartmentRepository $deptRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-employees');

        return $this->renderInertia('HR/Employees/Index', [
            'employees' => $this->employeeRepo->paginate($this->getPerPage(), ['department', 'designation', 'property', 'branch']),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-employees');

        return $this->renderInertia('HR/Employees/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
            'departments' => $this->deptRepo->all(),
            'designations' => \App\Models\Designation::all(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->employeeRepo->create($request->validated());

        return $this->redirectRoute('hr.employees.index', 'Employee created successfully');
    }

    public function show(int $id): Response
    {
        $employee = $this->employeeRepo->findOrFail($id);
        $this->authorize('manage-employees');

        return $this->renderInertia('HR/Employees/Show', [
            'employee' => $employee->load('property', 'branch', 'department', 'designation', 'user'),
        ]);
    }

    public function edit(int $id): Response
    {
        $employee = $this->employeeRepo->findOrFail($id);
        $this->authorize('manage-employees');

        return $this->renderInertia('HR/Employees/Edit', [
            'employee' => $employee,
            'properties' => $this->propertyRepo->getActiveProperties(),
            'departments' => $this->deptRepo->all(),
            'designations' => \App\Models\Designation::all(),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, int $id): RedirectResponse
    {
        $this->employeeRepo->update($id, $request->validated());

        return $this->redirectRoute('hr.employees.index', 'Employee updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $employee = $this->employeeRepo->findOrFail($id);
        $this->authorize('manage-employees');
        $this->employeeRepo->delete($id);

        return $this->redirectRoute('hr.employees.index', 'Employee deleted successfully');
    }

    public function uploadDocument(Request $request, int $id): RedirectResponse
    {
        $employee = $this->employeeRepo->findOrFail($id);
        $this->authorize('manage-employees');
        $validated = $request->validate([
            'document_type' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $path = $request->file('file')->store("employees/{$id}/documents", 'public');

        $employee->documents()->create([
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        return $this->redirectBack('Document uploaded successfully');
    }
}
