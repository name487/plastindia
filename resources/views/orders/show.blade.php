@extends('layouts.app')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto px-2 sm:px-4" style="max-width: 80rem;">
            <!-- Header -->
            <div class="mb-8">
                <a href="{{ route('orders.index') }}" class="text-brand-text hover:text-gray-900 font-semibold mb-4 inline-flex items-center gap-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Orders
                </a>
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">{{ $order->order_number }}</h1>
                        <p class="text-gray-600 mt-2 text-sm">Placed on {{ $order->created_at->format('d M Y') }} at {{ $order->created_at->format('h:i A') }}</p>
                        <p class="text-gray-600 mt-1 text-sm">Payment: @include('orders._payment_badge')</p>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        @if($order->status !== 'pending')
                        <a href="{{ route('orders.invoice', $order) }}"
                           class="inline-flex items-center gap-2 px-5 py-3 bg-brand hover:bg-brand-dark text-gray-900 text-sm font-semibold rounded-lg shadow-md transition w-fit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"></path>
                            </svg>
                            Download Proforma Invoice
                        </a>
                        @endif
                        <span class="inline-block px-6 py-3 text-base font-bold rounded-lg w-fit
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-900
                            @elseif($order->status === 'confirmed') bg-blue-100 text-blue-900
                            @elseif($order->status === 'shipped') bg-purple-100 text-purple-900
                            @elseif($order->status === 'delivered') bg-green-100 text-green-900
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-900
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="space-y-6">
                <!-- Order Items Card -->
                @php
                    $showGst = $order->gstBillable();
                    // Pricing (rates/amounts) is only shown to the customer once the
                    // order moves past pending — prices aren't finalised while pending.
                    $showPricing = $order->status !== 'pending';
                @endphp
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-xl font-bold text-gray-900">Order Items</h2>
                        @if($showGst)
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">GST @ 18% applied</span>
                        @elseif(!$showPricing)
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">Pricing available once confirmed</span>
                        @else
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">GST added once confirmed</span>
                        @endif
                    </div>
                    <div class="bg-gray-50 rounded-lg overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-200 text-gray-700">
                                    <th class="text-center px-3 py-3 font-semibold">Sr. No.</th>
                                    <th class="text-left px-3 py-3 font-semibold">Item</th>
                                    <th class="text-center px-3 py-3 font-semibold">Qty</th>
                                    <th class="text-center px-3 py-3 font-semibold">Pkg</th>
                                    <th class="text-center px-3 py-3 font-semibold">Total Qty</th>
                                    @if($showPricing)
                                        <th class="text-right px-3 py-3 font-semibold">Rate</th>
                                        <th class="text-right px-3 py-3 font-semibold">Net Amt</th>
                                    @endif
                                    @if($showGst)
                                        <th class="text-right px-3 py-3 font-semibold">GST (18%)</th>
                                        <th class="text-right px-3 py-3 font-semibold">Total</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    @php
                                        $perBox = $item->product->qty_per_box ?? 1;
                                        $lineGst = round($item->subtotal * $order->gstRate(), 2);
                                    @endphp
                                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                                        <td class="px-3 py-3 text-center text-gray-700">{{ $loop->iteration }}</td>
                                        <td class="px-3 py-3">
                                            <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                                            <p class="text-xs text-gray-500">SKU: {{ $item->product_id }}</p>
                                        </td>
                                        <td class="px-3 py-3 text-center text-gray-900">
                                            {{ $item->quantity }}
                                            @if($item->pendingQty() > 0)
                                                <p class="text-[11px] text-amber-600 whitespace-nowrap">Delivered {{ $item->deliveredQty() }}</p>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-center text-gray-900">{{ $item->product->qty_per_box ?? '—' }}</td>
                                        <td class="px-3 py-3 text-center font-semibold text-gray-900">{{ $perBox * $item->deliveredQty() }}</td>
                                        @if($showPricing)
                                            <td class="px-3 py-3 text-right text-gray-700">₹{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="px-3 py-3 text-right {{ $showGst ? 'text-gray-900' : 'font-bold text-gray-900' }}">₹{{ number_format($item->subtotal, 2) }}</td>
                                        @endif
                                        @if($showGst)
                                            <td class="px-3 py-3 text-right text-gray-700">₹{{ number_format($lineGst, 2) }}</td>
                                            <td class="px-3 py-3 text-right font-bold text-gray-900">₹{{ number_format($item->subtotal + $lineGst, 2) }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-100 border-t-2 border-gray-300 font-bold text-gray-900">
                                    <td class="px-3 py-3 text-center" colspan="2">Total</td>
                                    <td class="px-3 py-3 text-center">{{ $order->items->sum('quantity') }}</td>
                                    <td class="px-3 py-3"></td>
                                    <td class="px-3 py-3 text-center">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</td>
                                    @if($showPricing)
                                        <td class="px-3 py-3"></td>
                                        <td class="px-3 py-3 text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                                    @endif
                                    @if($showGst)
                                        <td class="px-3 py-3 text-right">₹{{ number_format($order->gstAmount(), 2) }}</td>
                                        <td class="px-3 py-3 text-right text-green-700">₹{{ number_format($order->subtotal + $order->gstAmount(), 2) }}</td>
                                    @endif
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @include('orders._notes')
                </div>

                <!-- Delivery Address -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Delivery Address</h2>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-800 whitespace-pre-line">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Summary</h2>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Total Items</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $order->items->sum('quantity') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Total Products</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $order->items->count() }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Total Qty</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->deliveredQty()) }}</p>
                            </div>
                        </div>
                    </div>
                    @if($showPricing)
                    <div class="bg-white border border-gray-200 rounded-lg p-6 max-w-md ml-auto">
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Net Amount</span>
                                <span class="font-semibold text-gray-900">₹{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            @if($showGst)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">GST (18%)</span>
                                    <span class="font-semibold text-gray-900">₹{{ number_format($order->gstAmount(), 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center border-t border-gray-200 pt-2 mt-1">
                                <span class="text-base font-bold text-gray-900">Total</span>
                                <span class="text-xl font-bold text-brand-text">₹{{ number_format($order->customerTotal(), 2) }}</span>
                            </div>
                            @unless($showGst)
                                <p class="text-[11px] text-amber-600 pt-1">18% GST will be added to your total once the order is confirmed.</p>
                            @endunless
                        </div>
                    </div>
                    @else
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 max-w-md ml-auto">
                        <p class="text-sm text-amber-700">Pricing will be shared once your order is confirmed.</p>
                    </div>
                    @endif
                </div>

                <!-- Documents -->
                @if($order->pi_file || $order->pi_link || $order->invoice_file || $order->invoice_link || $order->docket_file || $order->docket_link)
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-3">Documents</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if($order->pi_file || $order->pi_link)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-semibold text-gray-900 mb-2">PI (Proforma Invoice)</h3>
                                    @if($order->pi_file)
                                        <a href="{{ asset($order->pi_file) }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21l-8.5-10.5a1 1 0 0 1 0-1.41l8.5-8.59m0 0l8.5 8.59a1 1 0 0 1 0 1.41L12 21z"></path>
                                            </svg>
                                            Download PDF
                                        </a>
                                    @else
                                        <a href="{{ $order->pi_link }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            View Document
                                        </a>
                                    @endif
                                </div>
                            @endif

                            @if($order->invoice_file || $order->invoice_link)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-semibold text-gray-900 mb-2">Invoice</h3>
                                    @if($order->invoice_file)
                                        <a href="{{ asset($order->invoice_file) }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21l-8.5-10.5a1 1 0 0 1 0-1.41l8.5-8.59m0 0l8.5 8.59a1 1 0 0 1 0 1.41L12 21z"></path>
                                            </svg>
                                            Download PDF
                                        </a>
                                    @else
                                        <a href="{{ $order->invoice_link }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            View Document
                                        </a>
                                    @endif
                                </div>
                            @endif

                            @if($order->docket_file || $order->docket_link)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-semibold text-gray-900 mb-2">Docket No</h3>
                                    @if($order->docket_file)
                                        <a href="{{ asset($order->docket_file) }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21l-8.5-10.5a1 1 0 0 1 0-1.41l8.5-8.59m0 0l8.5 8.59a1 1 0 0 1 0 1.41L12 21z"></path>
                                            </svg>
                                            Download PDF
                                        </a>
                                    @else
                                        <a href="{{ $order->docket_link }}" target="_blank" class="text-brand-text hover:text-gray-900 font-semibold text-sm inline-flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            View Document
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('orders.index') }}" class="flex-1 px-6 py-3 bg-brand hover:bg-brand-dark text-gray-900 font-bold rounded-lg text-center transition">
                        Back to Orders
                    </a>
                    @if(in_array($order->status, ['pending', 'confirmed']))
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to cancel this order? This action cannot be undone.');">
                            @csrf
                            <button type="submit" class="w-full px-6 py-3 border-2 border-red-600 text-red-600 hover:bg-red-50 font-bold rounded-lg transition">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
