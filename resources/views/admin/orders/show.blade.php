@extends('layouts.admin')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $order->order_number }}</h1>
            <p class="text-gray-600 mt-1">Placed on {{ $order->created_at->format('d M Y \a\t h:i A') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.invoice', $order) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"></path>
                </svg>
                Download Proforma Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition">
                Back to Orders
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Customer Info -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Customer</h3>
            <p class="text-gray-700 mb-1"><strong>Name:</strong> {{ $order->user?->name }}</p>
            <p class="text-gray-700 mb-1"><strong>Email:</strong> {{ $order->user?->email }}</p>
            <p class="text-gray-700"><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
        </div>

        <!-- Order Status -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Status</h3>
            <span class="inline-block px-4 py-2 text-base font-bold rounded-lg
                @if($order->status === 'pending') bg-yellow-100 text-yellow-900
                @elseif($order->status === 'confirmed') bg-blue-100 text-blue-900
                @elseif($order->status === 'shipped') bg-purple-100 text-purple-900
                @elseif($order->status === 'delivered') bg-green-100 text-green-900
                @elseif($order->status === 'cancelled') bg-red-100 text-red-900
                @endif">
                {{ ucfirst($order->status) }}
            </span>
            <p class="mt-3 text-sm text-gray-600">Payment: @include('orders._payment_badge')</p>
        </div>

        <!-- Order Total -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Amount</h3>
            <p class="text-3xl font-bold text-gray-900">₹{{ number_format($order->grandTotal(), 2) }}</p>
            <p class="text-gray-600 text-sm mt-2">Net Amount: ₹{{ number_format($order->subtotal, 2) }}</p>
            <p class="text-gray-600 text-sm">GST (18%): ₹{{ number_format($order->gstAmount(), 2) }}</p>
            @unless($order->gstBillable())
                <p class="text-amber-600 text-xs mt-1">GST is billed to the customer once the order is confirmed.</p>
            @endunless
        </div>
    </div>

    <!-- Order Items -->
    @php $gstRate = $order->gstRate(); @endphp
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Order Items</h3>
            <span class="inline-block px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold">GST @ 18%</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-100 border-b text-gray-700">
                        <th class="px-3 py-3 text-center font-semibold">Sr. No.</th>
                        <th class="px-3 py-3 text-left font-semibold">Item</th>
                        <th class="px-3 py-3 text-center font-semibold">Qty</th>
                        <th class="px-3 py-3 text-center font-semibold">Pkg</th>
                        <th class="px-3 py-3 text-center font-semibold">Total Qty</th>
                        <th class="px-3 py-3 text-right font-semibold">Rate</th>
                        <th class="px-3 py-3 text-right font-semibold">Net Amt</th>
                        <th class="px-3 py-3 text-right font-semibold">GST</th>
                        <th class="px-3 py-3 text-right font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        @php
                            $perBox = $item->product->qty_per_box ?? 1;
                            $lineGst = round($item->subtotal * $gstRate, 2);
                        @endphp
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-3 py-3 text-center text-gray-700">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 font-semibold text-gray-900">{{ $item->product_name }}</td>
                            <td class="px-3 py-3 text-center text-gray-700">
                                {{ $item->quantity }}
                                @if($item->pendingQty() > 0)
                                    <p class="text-[11px] text-amber-600 whitespace-nowrap">Delivered {{ $item->deliveredQty() }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center text-gray-700">{{ $item->product->qty_per_box ?? '—' }}</td>
                            <td class="px-3 py-3 text-center font-semibold text-gray-900">{{ $perBox * $item->deliveredQty() }}</td>
                            <td class="px-3 py-3 text-right text-gray-700">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-3 py-3 text-right text-gray-900">₹{{ number_format($item->subtotal, 2) }}</td>
                            <td class="px-3 py-3 text-right text-gray-700">₹{{ number_format($lineGst, 2) }}</td>
                            <td class="px-3 py-3 text-right font-bold text-gray-900">₹{{ number_format($item->subtotal + $lineGst, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 border-t-2 border-gray-300 font-bold text-gray-900">
                        <td class="px-3 py-3 text-center" colspan="2">Total</td>
                        <td class="px-3 py-3 text-center">{{ $order->items->sum('quantity') }}</td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3 text-center">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</td>
                        <td class="px-3 py-3"></td>
                        <td class="px-3 py-3 text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                        <td class="px-3 py-3 text-right">₹{{ number_format($order->gstAmount(), 2) }}</td>
                        <td class="px-3 py-3 text-right text-green-700">₹{{ number_format($order->subtotal + $order->gstAmount(), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @include('orders._notes')
    </div>

    <!-- Delivery Address -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Address</h3>
        <p class="text-gray-700 whitespace-pre-line">{{ $order->shipping_address }}</p>
    </div>

    <!-- Documents Section -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Documents</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- PI -->
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-2">PI (Proforma Invoice)</h4>
                @if($order->pi_file)
                    <a href="{{ asset($order->pi_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">📄 Download PDF</a>
                @elseif($order->pi_link)
                    <a href="{{ $order->pi_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">🔗 View Document</a>
                @else
                    <p class="text-gray-500 text-sm">Not uploaded</p>
                @endif
            </div>

            <!-- Invoice -->
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-2">Invoice</h4>
                @if($order->invoice_file)
                    <a href="{{ asset($order->invoice_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">📄 Download PDF</a>
                @elseif($order->invoice_link)
                    <a href="{{ $order->invoice_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">🔗 View Document</a>
                @else
                    <p class="text-gray-500 text-sm">Not uploaded</p>
                @endif
            </div>

            <!-- Docket -->
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-2">Docket No</h4>
                @if($order->docket_file)
                    <a href="{{ asset($order->docket_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">📄 Download PDF</a>
                @elseif($order->docket_link)
                    <a href="{{ $order->docket_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">🔗 View Document</a>
                @else
                    <p class="text-gray-500 text-sm">Not uploaded</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Button -->
    <div>
        <a href="{{ route('admin.orders.edit', $order) }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
            Edit Status & Documents
        </a>
    </div>
</div>
@endsection
