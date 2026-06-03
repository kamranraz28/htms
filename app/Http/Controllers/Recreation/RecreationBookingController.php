<?php

namespace App\Http\Controllers\Recreation;

use App\Http\Controllers\Controller;
use App\Models\RecreationBooking;
use App\Repositories\PropertyRepository;
use App\Services\RecreationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RecreationBookingController extends Controller
{
    public function __construct(
        protected RecreationService $recreationService,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', RecreationBooking::class);

        return $this->renderInertia('Recreation/Bookings/Index', [
            'bookings' => RecreationBooking::with('activity', 'guest', 'property')
                ->orderBy('booking_date', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', RecreationBooking::class);

        return $this->renderInertia('Recreation/Bookings/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', RecreationBooking::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'guest_id' => 'required|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'recreation_activity_id' => 'required|exists:recreation_activities,id',
            'booking_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'number_of_guests' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $result = $this->recreationService->createBooking($validated);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $booking = RecreationBooking::findOrFail($id);
        $this->authorize('update', $booking);
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);

        $booking->update($validated);

        return $this->redirectBack('Status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $booking = RecreationBooking::findOrFail($id);
        $this->authorize('delete', $booking);
        $booking->delete();

        return $this->redirectRoute('recreation.bookings.index', 'Booking deleted');
    }
}
