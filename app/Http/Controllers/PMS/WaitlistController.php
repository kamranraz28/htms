<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\Waitlist;
use App\Repositories\PropertyRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class WaitlistController extends Controller
{
    public function __construct(protected PropertyRepository $propertyRepo) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Waitlist::class);

        return $this->renderInertia('PMS/Waitlists/Index', [
            'waitlists' => Waitlist::with('guest', 'property', 'roomType')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Waitlist::class);

        return $this->renderInertia('PMS/Waitlists/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Waitlist::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'guest_id' => 'required|exists:guests,id',
            'room_type_id' => 'required|exists:room_types,id',
            'requested_check_in' => 'required|date',
            'requested_check_out' => 'required|date|after:requested_check_in',
            'no_of_adults' => 'required|integer|min:1',
            'no_of_children' => 'required|integer|min:0',
            'priority' => 'required|in:low,medium,high,urgent',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,notified,converted,cancelled',
        ]);

        Waitlist::create($validated);

        return $this->redirectRoute('pms.waitlists.index', 'Guest added to waitlist');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $waitlist = Waitlist::findOrFail($id);
        $this->authorize('update', $waitlist);
        $validated = $request->validate(['status' => 'required|in:pending,notified,converted,cancelled']);

        $waitlist->update($validated);

        return $this->redirectBack('Waitlist status updated');
    }

    public function destroy(int $id): RedirectResponse
    {
        $waitlist = Waitlist::findOrFail($id);
        $this->authorize('delete', $waitlist);
        $waitlist->delete();

        return $this->redirectRoute('pms.waitlists.index', 'Waitlist entry removed');
    }
}
