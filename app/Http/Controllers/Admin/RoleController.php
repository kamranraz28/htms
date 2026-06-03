<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        protected RoleRepository $roleRepo,
        protected PermissionRepository $permissionRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-roles');

        return $this->renderInertia('Admin/Roles/Index', [
            'roles' => Role::withCount('permissions')->withCount('users')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-roles');

        return $this->renderInertia('Admin/Roles/Create', [
            'permissions' => $this->permissionRepo->all(),
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = $this->roleRepo->create($request->validated());
        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return $this->redirectRoute('admin.roles.index', 'Role created successfully');
    }

    public function show(int $id): Response
    {
        $role = $this->roleRepo->findOrFail($id);
        $this->authorize('manage-roles');

        return $this->renderInertia('Admin/Roles/Show', [
            'role' => $role->load('permissions'),
        ]);
    }

    public function edit(int $id): Response
    {
        $role = $this->roleRepo->findOrFail($id);
        $this->authorize('manage-roles');

        return $this->renderInertia('Admin/Roles/Edit', [
            'role' => $role->load('permissions'),
            'permissions' => $this->permissionRepo->all(),
        ]);
    }

    public function update(UpdateRoleRequest $request, int $id): RedirectResponse
    {
        $role = $this->roleRepo->update($id, $request->validated());
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return $this->redirectRoute('admin.roles.index', 'Role updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $role = $this->roleRepo->findOrFail($id);
        $this->authorize('manage-roles');
        $this->roleRepo->delete($id);

        return $this->redirectRoute('admin.roles.index', 'Role deleted successfully');
    }
}
