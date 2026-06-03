<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuestResource;
use App\Models\Guest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(): JsonResponse
    {
        $guests = Guest::with('property', 'guestCategory')
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 15));

        return $this->jsonSuccess(GuestResource::collection($guests));
    }

    public function show(int $id): JsonResponse
    {
        $guest = Guest::with('property', 'reservations', 'documents', 'loyaltyPoints')->findOrFail($id);

        return $this->jsonSuccess(new GuestResource($guest));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:50',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address_line_1' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:100',
        ]);

        $guest = Guest::create($validated);

        return $this->jsonSuccess(new GuestResource($guest), 'Guest created', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $guest = Guest::findOrFail($id);
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:guests,email,' . $id,
            'phone' => 'required|string|max:50',
            'gender' => 'nullable|in:male,female,other',
            'address_line_1' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);

        $guest->update($validated);

        return $this->jsonSuccess(new GuestResource($guest), 'Guest updated');
    }

    public function search(Request $request): JsonResponse
    {
        $q = $request->get('q');
        $guests = Guest::where(function ($query) use ($q) {
            $query->where('first_name', 'like', "%{$q}%")
                ->orWhere('last_name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%");
        })->limit(20)->get();

        return $this->jsonSuccess(GuestResource::collection($guests));
    }
}
