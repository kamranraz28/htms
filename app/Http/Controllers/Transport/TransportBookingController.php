<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransportBookingRequest;
use App\Models\TransportBooking;
use App\Repositories\TransportBookingRepository;
use App\Services\TransportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TransportBookingController extends Controller
{
    public function __construct(
        protected TransportBookingRepository $bookingRepo,
        protected TransportService $transportService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', TransportBooking::class);

        return $this->renderInertia('Transport/Bookings/Index', [
            'bookings' => $this->bookingRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', TransportBooking::class);

        return $this->renderInertia('Transport/Bookings/Create');
    }

    public function store(StoreTransportBookingRequest $request): RedirectResponse
    {
        $result = $this->transportService->createBooking($request->validated());

        if (!$result['success']) {
            return $this->redirectBack($result['message'], 'error');
        }

        return $this->redirectRoute('transport.bookings.show', 'Booking created successfully', ['booking' => $result['data']['id']]);
    }

    public function show(int $id): Response
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('view', $booking);

        return $this->renderInertia('Transport/Bookings/Show', [
            'booking' => $booking->load('property', 'guest', 'vehicle', 'driver'),
        ]);
    }

    public function edit(int $id): Response
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);

        return $this->renderInertia('Transport/Bookings/Edit', ['booking' => $booking]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'pickup_location' => 'required|string|max:500',
            'dropoff_location' => 'required|string|max:500',
            'pickup_datetime' => 'required|date',
            'dropoff_datetime' => 'required|date|after:pickup_datetime',
            'no_of_passengers' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $this->bookingRepo->update($id, $validated);

        return $this->redirectRoute('transport.bookings.index', 'Booking updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('update', $booking);
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,in_progress,completed,cancelled']);

        $this->bookingRepo->update($id, $validated);

        return $this->redirectBack('Status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $booking = $this->bookingRepo->findOrFail($id);
        $this->authorize('delete', $booking);
        $this->bookingRepo->delete($id);

        return $this->redirectRoute('transport.bookings.index', 'Booking deleted successfully');
    }
}
