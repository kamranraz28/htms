<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $order->order_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; margin: 0; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #d97706; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 22px; color: #d97706; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 4px 0; font-size: 11px; color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; font-size: 11px; }
        .info-table td { padding: 2px 5px; }
        .info-table td:last-child { text-align: right; font-weight: bold; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .items-table th { background: #fbbf24; color: #fff; padding: 7px 8px; text-align: left; font-size: 11px; text-transform: uppercase; }
        .items-table td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        .items-table tr:last-child td { border-bottom: none; }
        .amount { text-align: right; }
        .totals { width: 100%; margin-top: 10px; }
        .totals td { padding: 3px 8px; font-size: 11px; }
        .totals .grand-total td { font-size: 15px; font-weight: bold; padding-top: 8px; border-top: 2px solid #333; }
        .footer { text-align: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid #d1d5db; font-size: 10px; color: #888; }
        .footer p { margin: 2px 0; }
        .badge { display: inline-block; background: #d97706; color: #fff; padding: 2px 10px; font-size: 10px; border-radius: 3px; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $order->outlet?->name ?? 'Restaurant' }}</h1>
        @if($order->outlet)
            <p>{{ $order->outlet->address ?? '' }}</p>
            <p>Tel: {{ $order->outlet->phone ?? '' }}</p>
        @endif
        <p style="margin-top:6px;"><span class="badge">Tax Invoice</span></p>
    </div>

    <table class="info-table">
        <tr>
            <td>Invoice #</td>
            <td>{{ $order->order_number }}</td>
            <td>Date</td>
            <td>{{ $order->created_at->format('d-m-Y h:i A') }}</td>
        </tr>
        <tr>
            <td>Customer</td>
            <td>{{ $order->customer_name ?? 'Walk-in' }}</td>
            <td>Table</td>
            <td>{{ $order->table?->table_number ?? ($order->table?->name ?? 'Takeaway') }}</td>
        </tr>
        <tr>
            <td>Order Type</td>
            <td>{{ ucfirst(str_replace('_', ' ', $order->order_type ?? 'dine_in')) }}</td>
            <td>Payment</td>
            <td>{{ ucfirst($order->payment_status ?? 'pending') }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width:55%;">Item</th>
                <th style="width:15%;" class="amount">Price</th>
                <th style="width:10%;" class="amount">Qty</th>
                <th style="width:20%;" class="amount">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->posOrderItems as $item)
            <tr>
                <td>{{ $item->menuItem?->name ?? 'Item #'.$item->menu_item_id }}</td>
                <td class="amount">{{ number_format($item->unit_price, 2) }}</td>
                <td class="amount">{{ $item->quantity }}</td>
                <td class="amount">{{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width:80%;">Subtotal</td>
            <td class="amount">{{ number_format($order->subtotal ?? 0, 2) }}</td>
        </tr>
        @if(($order->tax_amount ?? 0) > 0)
        <tr>
            <td>Tax</td>
            <td class="amount">{{ number_format($order->tax_amount, 2) }}</td>
        </tr>
        @endif
        @if(($order->service_charge ?? 0) > 0)
        <tr>
            <td>Service Charge</td>
            <td class="amount">{{ number_format($order->service_charge, 2) }}</td>
        </tr>
        @endif
        @if(($order->discount_amount ?? 0) > 0)
        <tr>
            <td>Discount</td>
            <td class="amount">-{{ number_format($order->discount_amount, 2) }}</td>
        </tr>
        @endif
        <tr class="grand-total">
            <td>Total</td>
            <td class="amount">{{ number_format($order->grand_total ?? $order->subtotal, 2) }}</td>
        </tr>
    </table>

    @if(($order->notes ?? ''))
    <p style="margin-top:15px; font-size:10px; color:#666;"><strong>Notes:</strong> {{ $order->notes }}</p>
    @endif

    <div class="footer">
        <p><strong>Thank you for dining with us!</strong></p>
        <p>This is a computer-generated receipt.</p>
        <p style="margin-top:4px; font-size:9px;">{{ $order->order_number }} | {{ $order->created_at->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
