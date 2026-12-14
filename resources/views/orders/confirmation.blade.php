@extends('layouts.app')

@section('title', 'Order Confirmed')
<style>
    .bg-gray-50.rounded-lg {
    overflow-y: auto;
} 
    </style>
@section('content')
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto w-full bg-white rounded-lg shadow-lg p-8 md:p-12" style="max-width: 83rem;">
            <!-- Success Icon -->
            <div class="flex justify-center mb-6">
                <div class="rounded-full bg-green-100 p-6">
                    <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Success Message -->
            <h1 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-2">
                Order Placed Successfully!
            </h1>
            <p class="text-center text-gray-600 mb-8">
                Thank you for your order. Your order has been confirmed and will be processed soon.
            </p>

            <!-- Order Details -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Order Number</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Order Date</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $order->created_at->format('d M, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Order Status</p>
                        <span class="inline-block px-4 py-2 text-base font-bold rounded-lg w-fit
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

            <!-- Delivery Address -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Delivery Address</h2>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="text-gray-800 whitespace-pre-line">{{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Order Items</h2>
                <div class="bg-gray-50 rounded-lg overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200">
                                <th class="text-left px-4 py-3 font-semibold text-gray-700">Product</th>
                                <th class="text-center px-4 py-3 font-semibold text-gray-700">Per Box Qty</th>
                                <th class="text-center px-4 py-3 font-semibold text-gray-700">Quantity</th>
                                <th class="text-center px-4 py-3 font-semibold text-gray-700">Total Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                                        <p class="text-sm text-gray-600">SKU: {{ $item->product_id }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <p class="font-semibold text-gray-900">{{ $item->product->qty_per_box ?? '—' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <p class="font-semibold text-gray-900">{{ $item->quantity }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <p class="font-semibold text-gray-900">{{ ($item->product->qty_per_box ?? 1) * $item->quantity }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 border-t-2 border-gray-300">
                                <td class="px-4 py-3 font-bold text-gray-900" colspan="2">Total</td>
                                <td class="px-4 py-3 text-center font-bold text-gray-900">{{ $order->items->sum('quantity') }}</td>
                                <td class="px-4 py-3 text-center font-bold text-gray-900">{{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->quantity) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('orders.show', $order) }}" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-center transition">
                    View Order Details
                </a>
                <a href="{{ route('home') }}" class="flex-1 px-6 py-3 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold rounded-lg text-center transition">
                    Continue Shopping
                </a>
            </div>

            <!-- Support -->
            <div class="text-center mt-8 pt-6 border-t border-gray-200">
                <p class="text-gray-600 text-sm">
                    Need help? <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Contact us</a>
                </p>
            </div>
        </div>
    </div>
@endsection
