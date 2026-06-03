<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Repositories\PropertyRepository;
use App\Repositories\VendorRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class VendorController extends Controller
{
    public function __construct(
        protected VendorRepository $vendorRepo,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Vendor::class);

        return $this->renderInertia('Inventory/Vendors/Index', [
            'vendors' => $this->vendorRepo->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Vendor::class);

        return $this->renderInertia('Inventory/Vendors/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Vendor::class);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'code' => 'required|string|max:50|unique:vendors,code',
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:50',
            'bank_ifsc' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $this->vendorRepo->create($validated);

        return $this->redirectRoute('inventory.vendors.index', 'Vendor created successfully');
    }

    public function show(int $id): Response
    {
        $vendor = $this->vendorRepo->findOrFail($id);
        $this->authorize('view', $vendor);

        return $this->renderInertia('Inventory/Vendors/Show', [
            'vendor' => $vendor->load('property', 'purchaseOrders'),
        ]);
    }

    public function edit(int $id): Response
    {
        $vendor = $this->vendorRepo->findOrFail($id);
        $this->authorize('update', $vendor);

        return $this->renderInertia('Inventory/Vendors/Edit', [
            'vendor' => $vendor,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $vendor = $this->vendorRepo->findOrFail($id);
        $this->authorize('update', $vendor);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:vendors,code,' . $id,
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:50',
            'bank_ifsc' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $this->vendorRepo->update($id, $validated);

        return $this->redirectRoute('inventory.vendors.index', 'Vendor updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $vendor = $this->vendorRepo->findOrFail($id);
        $this->authorize('delete', $vendor);
        $this->vendorRepo->delete($id);

        return $this->redirectRoute('inventory.vendors.index', 'Vendor deleted successfully');
    }
}
