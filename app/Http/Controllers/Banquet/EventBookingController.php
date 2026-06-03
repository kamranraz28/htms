<?php

namespace App\Http\Controllers\Banquet;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventBookingRequest;
use App\Models\EventBooking;
use App\Repositories\BanquetHallRepository;
use App\Repositories\EventBookingRepository;
use App\Repositories\EventTypeRepository;
use App\Services\BanquetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class EventBookingController extends Controller
{
    public function __construct(
        protected EventBookingRepository $bookingRepo,
        protected BanquetService $banquetService,
        protected BanquetHallRepository $hallRepo,
        protected EventTypeRepository $eventTypeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', EventBooking::class);

        return $this->renderInertia('Banquet/Bookings/Index', [
            'bookings' => $this->bookingRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', EventBooking::class);

        return $this->renderInertia('Banquet/Bookings/Create', [
            'halls' => $this->hallRepo->all(),
            'eventTypes' => $this->eventTypeRepo->all(),
        ]);
    }

    public function store(StoreEventBookingRequest $request): RedirectResponse
    {
        $result = $this->banquetService->createBooking($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('banquet.bookings.show', 'Event booking created successfully', ['booking' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('view', $booking);

        return $this->renderInertia('Banquet/Bookings/Show', [
            'booking' => $booking->load('property', 'branch', 'hall', 'eventType', 'guest', 'resourceAllocations.resource'),
        ]);
    }

    public function edit(int $id): Response
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);

        return $this->renderInertia('Banquet/Bookings/Edit', [
            'booking' => $booking,
            'halls' => $this->hallRepo->all(),
            'eventTypes' => $this->eventTypeRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);
        $validated = $request->validate([
            'hall_id' => 'required|exists:banquet_halls,id',
            'event_type_id' => 'required|exists:event_types,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'expected_guests' => 'required|integer|min:1',
            'confirmed_guests' => 'nullable|integer|min:1',
            'catering_required' => 'boolean',
            'total_amount' => 'required|numeric|min:0',
            'advance_amount' => 'nullable|numeric|min:0',
            'booking_status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $this->bookingRepo->update($id, $validated);

        return $this->redirectRoute('banquet.bookings.index', 'Booking updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);
        $validated = $request->validate(['booking_status' => 'required|in:pending,confirmed,completed,cancelled']);

        $this->bookingRepo->update($id, $validated);

        return $this->redirectBack('Booking status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('delete', $booking);
        $this->bookingRepo->delete($id);

        return $this->redirectRoute('banquet.bookings.index', 'Booking deleted successfully');
    }
}
