<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\PosOrder;
use App\Models\PosPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function processInvoicePayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        $payment = $invoice->invoicePayments()->create([
            'payment_method_id' => $validated['payment_method_id'],
            'amount' => $validated['amount'],
            'reference' => $validated['reference'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'payment_date' => now(),
            'status' => 'completed',
        ]);

        $paidTotal = $invoice->invoicePayments()->where('status', 'completed')->sum('amount');
        $invoice->update([
            'paid_amount' => $paidTotal,
            'balance_amount' => $invoice->total_amount - $paidTotal,
            'payment_status' => $paidTotal >= $invoice->total_amount ? 'paid' : 'partial',
        ]);

        return $this->jsonSuccess($payment, 'Payment processed successfully');
    }

    public function processPosPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pos_order_id' => 'required|exists:pos_orders,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:255',
        ]);

        $order = PosOrder::findOrFail($validated['pos_order_id']);

        $payment = $order->posPayments()->create([
            'payment_method_id' => $validated['payment_method_id'],
            'amount' => $validated['amount'],
            'reference' => $validated['reference'] ?? null,
            'payment_time' => now(),
            'status' => 'completed',
        ]);

        $paidTotal = $order->posPayments()->where('status', 'completed')->sum('amount');
        $order->update([
            'paid_amount' => $paidTotal,
            'balance_amount' => $order->total_amount - $paidTotal,
            'payment_status' => $paidTotal >= $order->total_amount ? 'paid' : 'partial',
        ]);

        return $this->jsonSuccess($payment, 'Payment processed successfully');
    }
}
