<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Repositories\PropertyRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): JsonResponse
    {
        $properties = $this->propertyRepo->paginate(request('per_page', 15));

        return $this->jsonSuccess(PropertyResource::collection($properties));
    }

    public function show(int $id): JsonResponse
    {
        $property = $this->propertyRepo->findOrFail($id);

        return $this->jsonSuccess(new PropertyResource($property->load('branches', 'rooms')));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:properties,code',
            'name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:100',
            'address_line_1' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'timezone' => 'nullable|string|max:100',
            'currency' => 'nullable|string|max:10',
            'status' => 'required|in:active,inactive',
        ]);

        $property = $this->propertyRepo->create($validated);

        return $this->jsonSuccess(new PropertyResource($property), 'Property created', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $property = $this->propertyRepo->findOrFail($id);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:properties,code,' . $id,
            'name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $property = $this->propertyRepo->update($id, $validated);

        return $this->jsonSuccess(new PropertyResource($property), 'Property updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->propertyRepo->findOrFail($id);
        $this->propertyRepo->delete($id);

        return $this->jsonSuccess(null, 'Property deleted');
    }
}
