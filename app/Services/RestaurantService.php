<?php

namespace App\Services;

use App\Repositories\PosOrderRepository;
use App\Repositories\KOTRepository;
use App\Repositories\OutletRepository;
use App\Repositories\InvoiceRepository;
use App\Models\PosOrder;
use App\Models\KOT;

class RestaurantService extends BaseService
{
    public function __construct(
        protected PosOrderRepository $orderRepo,
        protected KOTRepository $kotRepo,
        protected OutletRepository $outletRepo,
        protected InvoiceRepository $invoiceRepo,
    ) {}

    public function createOrder(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $outlet = $this->outletRepo->find($data['outlet_id']);

            $order = $this->orderRepo->create([
                'outlet_id'    => $data['outlet_id'],
                'property_id'  => $outlet?->property_id,
                'table_id'     => $data['table_no'] ?? $data['table_id'] ?? null,
                'customer_name' => $data['customer_name'] ?? null,
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'order_type'   => $data['order_type'] ?? 'dine_in',
                'subtotal'     => $data['subtotal'],
                'tax_amount'   => $data['tax'] ?? 0,
                'service_charge' => $data['service_charge'] ?? 0,
                'grand_total'  => $data['total'] ?? $data['subtotal'],
                'notes'        => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $order->posOrderItems()->create([
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity'     => $item['quantity'],
                    'unit_price'   => $item['unit_price'],
                    'total_price'  => $item['quantity'] * $item['unit_price'],
                    'notes'        => $item['notes'] ?? null,
                ]);
            }

            return $this->success($order->load('posOrderItems.menuItem'), 'Order created successfully');
        });
    }

    public function processPayment($orderId, array $paymentData): array
    {
        return $this->tryCatch(function () use ($orderId, $paymentData) {
            $order = $this->orderRepo->findOrFail($orderId);

            $order->payments()->create([
                'amount'           => $paymentData['amount'],
                'payment_method'   => $paymentData['payment_method'],
                'payment_reference'=> $paymentData['payment_reference'] ?? null,
                'notes'            => $paymentData['notes'] ?? null,
                'payment_date'     => now(),
            ]);

            $totalPaid = $order->payments()->sum('amount');
            $status = $totalPaid >= $order->total ? 'paid' : 'partially_paid';
            $order->update(['status' => $status]);

            return $this->success($order->load('payments'), 'Payment processed successfully');
        });
    }

    public function generateKOT($orderId): array
    {
        return $this->tryCatch(function () use ($orderId) {
            $order = $this->orderRepo->findOrFail($orderId);

            $kot = $this->kotRepo->create([
                'pos_order_id' => $orderId,
                'outlet_id'    => $order->outlet_id,
                'table_no'     => $order->table_no,
                'status'       => 'pending',
                'printed'      => false,
            ]);

            foreach ($order->items as $item) {
                $kot->items()->create([
                    'menu_item_name' => $item->menuItem?->name ?? 'Item',
                    'quantity'       => $item->quantity,
                    'notes'          => $item->notes,
                ]);
            }

            $order->update(['kot_generated' => true]);

            return $this->success($kot->load('items'), 'KOT generated successfully');
        });
    }

    public function splitBill($orderId, array $splits): array
    {
        return $this->tryCatch(function () use ($orderId, $splits) {
            $order = $this->orderRepo->findOrFail($orderId);

            foreach ($splits as $index => $split) {
                $splitOrder = $this->orderRepo->create([
                    'outlet_id'     => $order->outlet_id,
                    'guest_id'      => $split['guest_id'] ?? null,
                    'table_no'      => $order->table_no,
                    'subtotal'      => $split['subtotal'],
                    'tax'           => $split['tax'] ?? 0,
                    'service_charge' => $split['service_charge'] ?? 0,
                    'total'         => $split['total'],
                    'status'        => 'pending',
                    'order_type'    => $order->order_type,
                    'parent_order_id' => $orderId,
                    'notes'         => "Split #" . ($index + 1),
                ]);

                if (!empty($split['items'])) {
                    foreach ($split['items'] as $item) {
                        $splitOrder->items()->create($item);
                    }
                }
            }

            $order->update(['status' => 'split']);

            return $this->success(['parent' => $order], 'Bill split successfully');
        });
    }

    public function postToRoom($orderId, $reservationRoomId): array
    {
        return $this->tryCatch(function () use ($orderId, $reservationRoomId) {
            $order = $this->orderRepo->findOrFail($orderId);
            $order->update([
                'posted_to_room'     => true,
                'reservation_room_id' => $reservationRoomId,
                'status'             => 'posted_to_room',
            ]);

            $rr = \App\Models\ReservationRoom::findOrFail($reservationRoomId);
            $rr->charges()->create([
                'description' => 'Restaurant charge - Order #' . $order->id,
                'amount'      => $order->total,
                'charge_date' => now(),
            ]);

            return $this->success($order, 'Order posted to room successfully');
        });
    }
}
