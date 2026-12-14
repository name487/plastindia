<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Proforma Invoice - {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1f2937; padding: 24px; }
        .header { width: 100%; border-bottom: 3px solid #2563eb; padding-bottom: 12px; margin-bottom: 16px; }
        .company-name { font-size: 22px; font-weight: bold; color: #2563eb; }
        .invoice-title { font-size: 16px; font-weight: bold; text-align: right; color: #374151; text-transform: uppercase; letter-spacing: 2px; }
        .meta-table { width: 100%; margin-bottom: 16px; }
        .meta-table td { vertical-align: top; width: 50%; }
        .box { border: 1px solid #e5e7eb; border-radius: 4px; padding: 10px; }
        .box h4 { font-size: 10px; text-transform: uppercase; color: #6b7280; margin-bottom: 6px; letter-spacing: 1px; }
        .box p { margin-bottom: 2px; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-shipped { background: #ede9fe; color: #5b21b6; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .items-table th { background: #f3f4f6; border: 1px solid #d1d5db; padding: 6px 8px; font-size: 10px; text-transform: uppercase; color: #374151; }
        .items-table td { border: 1px solid #e5e7eb; padding: 6px 8px; }
        .items-table tfoot td { background: #f9fafb; font-weight: bold; border-top: 2px solid #9ca3af; }
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .summary-table { width: 45%; margin-left: 55%; border-collapse: collapse; }
        .summary-table td { padding: 5px 8px; }
        .summary-table .total-row td { border-top: 2px solid #374151; font-weight: bold; font-size: 13px; color: #2563eb; }
        .gst-note { color: #b45309; font-size: 10px; margin-top: 6px; text-align: right; }
        .bank-box { border: 1px solid #e5e7eb; border-left: 3px solid #2563eb; border-radius: 4px; padding: 10px 12px; margin-top: 20px; width: 100%; background: #f9fafb; }
        .bank-box h4 { font-size: 10px; text-transform: uppercase; color: #6b7280; margin-bottom: 6px; letter-spacing: 1px; }
        .bank-box p { margin-bottom: 2px; }
        .footer { margin-top: 28px; padding-top: 10px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 9px; }
    </style>
</head>
<body>
    @php
        // Admin downloads pass $complete = true to always render the full
        // GST breakdown and GST-inclusive total, regardless of order status.
        $complete = $complete ?? false;
        $showGst = $complete || $order->gstBillable();
        $gstRate = $order->gstRate();
    @endphp

    <!-- Header -->
    <table class="header">
        <tr>
            <td class="company-name">{{ config('app.name') }}</td>
            <td class="invoice-title">Proforma Invoice</td>
        </tr>
    </table>

    <!-- Order / Customer meta -->
    <table class="meta-table" cellspacing="6">
        <tr>
            <td>
                <div class="box">
                    <h4>Order Details</h4>
                    <p><strong>Order No:</strong> {{ $order->order_number }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Payment:</strong> {{ strtoupper($order->payment_method) }} ({{ $order->isPaid() ? 'PAID' : 'UNPAID' }})</p>
                    <p><strong>Status:</strong>
                        <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </p>
                </div>
            </td>
            <td>
                <div class="box">
                    <h4>Bill To / Deliver To</h4>
                    <p><strong>{{ $order->user?->name }}</strong></p>
                    @if($order->user?->company_name)
                        <p>{{ $order->user->company_name }}</p>
                    @endif
                    <p>{{ $order->shipping_address }}</p>
                    @if($order->shipping_phone && $order->shipping_phone !== 'N/A')
                        <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                    @endif
                    <p><strong>Email:</strong> {{ $order->user?->email }}</p>
                </div>
            </td>
        </tr>
    </table>

    <!-- Items -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="text-center">Sr. No.</th>
                <th class="text-left">Item</th>
                <th class="text-center">Qty</th>
                <th class="text-center">Pkg</th>
                <th class="text-center">Total Qty</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Net Amt</th>
                @if($showGst)
                    <th class="text-right">GST (18%)</th>
                    <th class="text-right">Total</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                @php
                    $perBox = $item->product->qty_per_box ?? 1;
                    $lineGst = round($item->subtotal * $gstRate, 2);
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-left">{{ $item->product_name }}</td>
                    <td class="text-center">
                        {{ $item->quantity }}
                        @if($item->pendingQty() > 0)
                            <br><span style="font-size: 9px;">(Delivered {{ $item->deliveredQty() }})</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->product->qty_per_box ?? '—' }}</td>
                    <td class="text-center">{{ $perBox * $item->deliveredQty() }}</td>
                    <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->subtotal, 2) }}</td>
                    @if($showGst)
                        <td class="text-right">₹{{ number_format($lineGst, 2) }}</td>
                        <td class="text-right">₹{{ number_format($item->subtotal + $lineGst, 2) }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="text-center" colspan="2">Total</td>
                <td class="text-center">{{ $order->items->sum('quantity') }}</td>
                <td></td>
                <td class="text-center">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</td>
                <td></td>
                <td class="text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                @if($showGst)
                    <td class="text-right">₹{{ number_format($order->gstAmount(), 2) }}</td>
                    <td class="text-right">₹{{ number_format($order->subtotal + $order->gstAmount(), 2) }}</td>
                @endif
            </tr>
        </tfoot>
    </table>

    @if($order->notes)
        <p style="font-size: 10px; margin: 6px 0; white-space: pre-line;"><strong>Note:</strong> {{ $order->notes }}</p>
    @endif

    <!-- Summary -->
    <table class="summary-table">
        <tr>
            <td class="text-left">Net Amount</td>
            <td class="text-right">₹{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        @if($showGst)
            <tr>
                <td class="text-left">GST (18%)</td>
                <td class="text-right">₹{{ number_format($order->gstAmount(), 2) }}</td>
            </tr>
        @endif
        <tr class="total-row">
            <td class="text-left">Total</td>
            <td class="text-right">₹{{ number_format($showGst ? $order->grandTotal() : $order->customerTotal(), 2) }}</td>
        </tr>
    </table>
    @unless($showGst)
        <p class="gst-note">18% GST will be added to your total once the order is confirmed.</p>
    @endunless

    <!-- Bank Details -->
    <div class="bank-box">
        <h4>Bank Details for Payment</h4>
        <p><strong>Plast India Packaging Pvt. Ltd.</strong></p>
        <p><strong>A/c No:</strong> 1218002100028340</p>
        <p><strong>Bank:</strong> Punjab National Bank</p>
        <p><strong>Branch:</strong> Marve Road, Malad (W)</p>
        <p><strong>IFSC Code:</strong> PUNB0121800</p>
    </div>

    <div class="footer">
        This is a computer-generated proforma invoice and does not require a signature.<br>
        {{ config('app.name') }} — Generated on {{ now()->format('d M Y, h:i A') }}
    </div>
</body>
</html>
