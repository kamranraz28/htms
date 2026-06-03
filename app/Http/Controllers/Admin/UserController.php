<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\BranchRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(
        protected UserRepository $userRepo,
        protected RoleRepository $roleRepo,
        protected PropertyRepository $propertyRepo,
        protected BranchRepository $branchRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-users');

        return $this->renderInertia('Admin/Users/Index', [
            'users' => \App\Models\User::with('roles')->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-users');

        return $this->renderInertia('Admin/Users/Create', [
            'roles' => $this->roleRepo->all(),
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = $this->userRepo->create($request->validated());
        if ($request->filled('roles')) {
            $user->syncRoles($request->roles);
        }

        return $this->redirectRoute('admin.users.index', 'User created successfully');
    }

    public function show(int $id): Response
    {
        $user = $this->userRepo->findOrFail($id);
        $this->authorize('manage-users');

        return $this->renderInertia('Admin/Users/Show', [
            'user' => $user->load('roles', 'property', 'branch', 'employee'),
        ]);
    }

    public function edit(int $id): Response
    {
        $user = $this->userRepo->findOrFail($id);
        $this->authorize('manage-users');

        return $this->renderInertia('Admin/Users/Edit', [
            'user' => $user->load('roles'),
            'roles' => $this->roleRepo->all(),
            'properties' => $this->propertyRepo->getActiveProperties(),
            'branches' => $this->branchRepo->all(),
        ]);
    }

    public function update(UpdateUserRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user = $this->userRepo->update($id, $data);
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return $this->redirectRoute('admin.users.index', 'User updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = $this->userRepo->findOrFail($id);
        $this->authorize('manage-users');
        $this->userRepo->delete($id);

        return $this->redirectRoute('admin.users.index', 'User deleted successfully');
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $user = $this->userRepo->findOrFail($id);
        $this->authorize('manage-users');
        $user->update(['is_active' => !$user->is_active]);

        return $this->redirectBack('User status updated');
    }
}
