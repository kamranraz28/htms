<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Repositories\PermissionRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct(protected PermissionRepository $permissionRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Permission::class);

        return $this->renderInertia('Admin/Permissions/Index', [
            'permissions' => $this->permissionRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Permission::class);

        return $this->renderInertia('Admin/Permissions/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Permission::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'guard_name' => 'nullable|string|max:255|default:web',
        ]);

        $this->permissionRepo->create($validated);

        return $this->redirectRoute('admin.permissions.index', 'Permission created successfully');
    }

    public function edit(int $id): Response
    {
        $permission = $this->permissionRepo->findOrFail($id);
        $this->authorize('update', $permission);

        return $this->renderInertia('Admin/Permissions/Edit', [
            'permission' => $permission,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $permission = $this->permissionRepo->findOrFail($id);
        $this->authorize('update', $permission);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'guard_name' => 'nullable|string|max:255',
        ]);

        $this->permissionRepo->update($id, $validated);

        return $this->redirectRoute('admin.permissions.index', 'Permission updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $permission = $this->permissionRepo->findOrFail($id);
        $this->authorize('delete', $permission);
        $this->permissionRepo->delete($id);

        return $this->redirectRoute('admin.permissions.index', 'Permission deleted successfully');
    }
}
