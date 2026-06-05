<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\TableReservation;
use App\Repositories\OutletRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class TableReservationController extends Controller
{
    public function __construct(protected OutletRepository $outletRepo) {}

    public function index(): Response
    {
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/TableReservations/Index', [
            'reservations' => TableReservation::with('outlet', 'table', 'guest')
                ->orderBy('reservation_date', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/TableReservations/Create', [
            'outlets' => $this->outletRepo->all(),
            'tables' => Table::orderBy('table_number')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-tables');

        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'table_id' => 'required|exists:tables,id',
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'nullable|string|max:20',
            'guest_email' => 'nullable|email|max:255',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'guests_count' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled',
        ]);

        $outlet = Outlet::findOrFail($validated['outlet_id']);

        $guest = Guest::create([
            'property_id' => $outlet->property_id,
            'guest_id' => 'WALKIN-' . now()->timestamp,
            'first_name' => $validated['guest_name'],
            'phone' => $validated['guest_phone'] ?? null,
            'email' => $validated['guest_email'] ?? null,
        ]);

        $validated['guest_id'] = $guest->id;
        unset($validated['guest_name'], $validated['guest_phone'], $validated['guest_email']);

        TableReservation::create($validated);

        return $this->redirectRoute('restaurant.table-reservations.index', 'Table reservation created successfully');
    }

    public function edit(int $id): Response
    {
        $reservation = TableReservation::with('table', 'guest')->findOrFail($id);
        $this->authorize('manage-tables');

        return $this->renderInertia('Restaurant/TableReservations/Edit', [
            'reservation' => $reservation,
            'outlets' => $this->outletRepo->all(),
            'tables' => Table::orderBy('table_number')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('manage-tables');

        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'table_id' => 'required|exists:tables,id',
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'nullable|string|max:20',
            'guest_email' => 'nullable|email|max:255',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'guests_count' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled',
        ]);

        if ($reservation->guest) {
            $reservation->guest->update([
                'first_name' => $validated['guest_name'],
                'phone' => $validated['guest_phone'] ?? null,
                'email' => $validated['guest_email'] ?? null,
            ]);
        } else {
            $outlet = Outlet::findOrFail($validated['outlet_id']);
            $guest = Guest::create([
                'property_id' => $outlet->property_id,
                'guest_id' => 'WALKIN-' . now()->timestamp,
                'first_name' => $validated['guest_name'],
                'phone' => $validated['guest_phone'] ?? null,
                'email' => $validated['guest_email'] ?? null,
            ]);
            $validated['guest_id'] = $guest->id;
        }

        unset($validated['guest_name'], $validated['guest_phone'], $validated['guest_email']);
        $reservation->update($validated);

        return $this->redirectRoute('restaurant.table-reservations.index', 'Reservation updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('manage-tables');
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,seated,completed,cancelled']);

        $reservation->update($validated);

        return $this->redirectBack('Status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('manage-tables');
        $reservation->delete();

        return $this->redirectRoute('restaurant.table-reservations.index', 'Reservation deleted successfully');
    }
}
