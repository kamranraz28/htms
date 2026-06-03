<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class PaymentGatewayController extends Controller
{
    public function index(): Response
    {
        $this->authorize('configurePaymentGateways');

        return $this->renderInertia('Admin/PaymentGateways/Index', [
            'gateways' => PaymentMethod::orderBy('name')->get(),
        ]);
    }

    public function edit(int $id): Response
    {
        $this->authorize('configurePaymentGateways');

        return $this->renderInertia('Admin/PaymentGateways/Edit', [
            'gateway' => PaymentMethod::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->authorize('configurePaymentGateways');
        $gateway = PaymentMethod::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payment_methods,code,' . $id,
            'is_active' => 'boolean',
            'config' => 'nullable|json',
            'description' => 'nullable|string',
        ]);

        $gateway->update($validated);

        return $this->redirectRoute('admin.payment-gateways.index', 'Payment gateway updated successfully');
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $this->authorize('configurePaymentGateways');
        $gateway = PaymentMethod::findOrFail($id);
        $gateway->update(['is_active' => !$gateway->is_active]);

        return $this->redirectBack('Gateway status toggled');
    }
}
