@extends('layouts.app')

@section('title', 'Order Review')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Review Your Order</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Items Review -->
            <div class="lg:col-span-2">
                <!-- Delivery Address -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Delivery Address</h2>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-gray-800 whitespace-pre-line">{{ $user->delivery_address ?? 'Not provided' }}</p>
                    </div>
                </div>

                <!-- Items Summary -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Items in Your Order</h2>

                    <div class="space-y-4">
                        @foreach($cart->items as $item)
                            <div class="flex items-center justify-between border-b border-gray-200 pb-4">
                                <div class="flex items-center gap-4 flex-1">
                                    @if($item->product->images && count($item->product->images) > 0)
                                        <img src="{{ asset('storage/' . $item->product->images[0]) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $item->product->name }}</h3>
                                        <p class="text-sm text-gray-600">SKU: {{ $item->product->code ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-700 mt-1">Per Box Qty: <span class="font-semibold">{{ $item->product->qty_per_box ?? '—' }}</span></p>
                                        <p class="text-sm text-gray-700">Quantity: <span class="font-semibold">{{ $item->quantity }}</span></p>
                                        <p class="text-sm text-gray-900">Total Qty: <span class="font-semibold">{{ ($item->product->qty_per_box ?? 1) * $item->quantity }}</span></p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Place Order Form -->
                    <form action="{{ route('orders.store') }}" method="POST" class="mt-8 pt-6 border-t border-gray-200">
                        @csrf
                        <input type="hidden" name="payment_method" value="cod">

                        <button type="submit" class="w-full px-6 py-4 bg-green-600 hover:bg-green-700 text-white font-bold text-lg rounded-lg shadow-md transition">
                            ✓ Place Order Now
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>

                    <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                        @foreach($cart->items as $item)
                            <div class="flex justify-between text-sm border-b border-gray-200 pb-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $item->product->name }}</p>
                                    <p class="text-gray-600">{{ $item->quantity }} × {{ $item->product->qty_per_box ?? 1 }}/box</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{{ ($item->product->qty_per_box ?? 1) * $item->quantity }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 border-t border-gray-200 pt-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Total Items</span>
                            <span class="font-semibold text-lg text-gray-900">{{ $cart->items->sum('quantity') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-900 border-t border-gray-200 pt-3">
                            <span class="font-bold">Total Qty</span>
                            <span class="font-bold text-lg">{{ $cart->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->quantity) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
