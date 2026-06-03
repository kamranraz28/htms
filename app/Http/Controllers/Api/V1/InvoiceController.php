<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(): JsonResponse
    {
        $invoices = Invoice::with('guest', 'reservation', 'invoiceItems', 'invoicePayments')
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 15));

        return $this->jsonSuccess(InvoiceResource::collection($invoices));
    }

    public function show(int $id): JsonResponse
    {
        $invoice = Invoice::with('guest', 'reservation', 'invoiceItems', 'invoicePayments', 'property')
            ->findOrFail($id);

        return $this->jsonSuccess(new InvoiceResource($invoice));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'guest_id' => 'required|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create($validated);
        foreach ($validated['items'] as $item) {
            $invoice->invoiceItems()->create($item);
        }

        return $this->jsonSuccess(new InvoiceResource($invoice->load('invoiceItems')), 'Invoice created', 201);
    }
}
