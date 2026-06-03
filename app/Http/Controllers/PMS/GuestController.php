<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuestRequest;
use App\Http\Requests\UpdateGuestRequest;
use App\Models\Guest;
use App\Repositories\GuestRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class GuestController extends Controller
{
    public function __construct(
        protected GuestRepository $guestRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Guest::class);

        return $this->renderInertia('PMS/Guests/Index', [
            'guests' => $this->guestRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Guest::class);

        return $this->renderInertia('PMS/Guests/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(StoreGuestRequest $request): RedirectResponse
    {
        $this->guestRepo->create($request->validated());

        return $this->redirectRoute('pms.guests.index', 'Guest created successfully');
    }

    public function show(int $id): Response
    {
        $guest = $this->guestRepo->findOrFail($id);
        $this->authorize('view', $guest);

        return $this->renderInertia('PMS/Guests/Show', [
            'guest' => $guest->load('property', 'reservations', 'documents', 'feedback', 'loyaltyPoints'),
        ]);
    }

    public function edit(int $id): Response
    {
        $guest = $this->guestRepo->findOrFail($id);
        $this->authorize('update', $guest);

        return $this->renderInertia('PMS/Guests/Edit', [
            'guest' => $guest,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(UpdateGuestRequest $request, int $id): RedirectResponse
    {
        $this->guestRepo->update($id, $request->validated());

        return $this->redirectRoute('pms.guests.index', 'Guest updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $guest = $this->guestRepo->findOrFail($id);
        $this->authorize('delete', $guest);
        $this->guestRepo->delete($id);

        return $this->redirectRoute('pms.guests.index', 'Guest deleted successfully');
    }

    public function search(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = $request->get('q');
        $guests = Guest::where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('code', 'like', "%{$query}%")
            ->where('status', 'active')
            ->limit(20)
            ->get();

        return response()->json($guests);
    }

    public function toggleBlacklist(Request $request, int $id): RedirectResponse
    {
        $guest = $this->guestRepo->findOrFail($id);
        $this->authorize('update', $guest);
        $validated = $request->validate([
            'is_blacklisted' => 'required|boolean',
            'blacklist_reason' => 'required_if:is_blacklisted,true|nullable|string',
        ]);

        $guest->update($validated);

        return $this->redirectBack($guest->is_blacklisted ? 'Guest blacklisted' : 'Guest removed from blacklist');
    }

    public function toggleVip(int $id): RedirectResponse
    {
        $guest = $this->guestRepo->findOrFail($id);
        $this->authorize('update', $guest);

        $guest->update(['is_vip' => !$guest->is_vip]);

        return $this->redirectBack($guest->is_vip ? 'VIP status added' : 'VIP status removed');
    }
}
