<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PropertyController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Property::class);

        return $this->renderInertia('Admin/Properties/Index', [
            'properties' => $this->propertyRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Property::class);

        return $this->renderInertia('Admin/Properties/Create');
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $this->propertyRepo->create($request->validated());

        return $this->redirectRoute('admin.properties.index', 'Property created successfully');
    }

    public function show(int $id): Response
    {
        $property = $this->propertyRepo->findOrFail($id);
        $this->authorize('view', $property);

        return $this->renderInertia('Admin/Properties/Show', [
            'property' => $property->load('branches', 'buildings', 'rooms'),
        ]);
    }

    public function edit(int $id): Response
    {
        $property = $this->propertyRepo->findOrFail($id);
        $this->authorize('update', $property);

        return $this->renderInertia('Admin/Properties/Edit', [
            'property' => $property,
        ]);
    }

    public function update(UpdatePropertyRequest $request, int $id): RedirectResponse
    {
        $this->propertyRepo->update($id, $request->validated());

        return $this->redirectRoute('admin.properties.index', 'Property updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $property = $this->propertyRepo->findOrFail($id);
        $this->authorize('delete', $property);
        $this->propertyRepo->delete($id);

        return $this->redirectRoute('admin.properties.index', 'Property deleted successfully');
    }
}
