<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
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
        $this->authorize('viewAny', TableReservation::class);

        return $this->renderInertia('Restaurant/TableReservations/Index', [
            'reservations' => TableReservation::with('outlet', 'tables', 'guest')
                ->orderBy('reservation_date', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', TableReservation::class);

        return $this->renderInertia('Restaurant/TableReservations/Create', [
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', TableReservation::class);
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'property_id' => 'required|exists:properties,id',
            'guest_id' => 'required|exists:guests,id',
            'table_ids' => 'required|array',
            'table_ids.*' => 'exists:tables,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled',
        ]);

        $reservation = TableReservation::create($validated);
        $reservation->tables()->sync($validated['table_ids']);

        return $this->redirectRoute('restaurant.table-reservations.index', 'Table reservation created successfully');
    }

    public function edit(int $id): Response
    {
        $reservation = TableReservation::with('tables')->findOrFail($id);
        $this->authorize('update', $reservation);

        return $this->renderInertia('Restaurant/TableReservations/Edit', [
            'reservation' => $reservation,
            'outlets' => $this->outletRepo->all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('update', $reservation);
        $validated = $request->validate([
            'outlet_id' => 'required|exists:outlets,id',
            'table_ids' => 'required|array',
            'table_ids.*' => 'exists:tables,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled',
        ]);

        $reservation->update($validated);
        $reservation->tables()->sync($validated['table_ids']);

        return $this->redirectRoute('restaurant.table-reservations.index', 'Reservation updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('update', $reservation);
        $validated = $request->validate(['status' => 'required|in:pending,confirmed,seated,completed,cancelled']);

        $reservation->update($validated);

        return $this->redirectBack('Status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $this->authorize('delete', $reservation);
        $reservation->delete();

        return $this->redirectRoute('restaurant.table-reservations.index', 'Reservation deleted successfully');
    }
}
