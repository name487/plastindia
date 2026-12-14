@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Shopping Cart</h1>
        </div>

        @if($cart->items->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 font-semibold text-gray-700">Product</th>
                                    <th class="text-center py-3 font-semibold text-gray-700">Per Box Qty</th>
                                    <th class="text-center py-3 font-semibold text-gray-700">Quantity</th>
                                    <th class="text-center py-3 font-semibold text-gray-700">Total Qty</th>
                                    <th class="text-center py-3 font-semibold text-gray-700">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="py-4">
                                            <div class="flex items-center gap-4">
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
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 text-center">
                                            <span class="text-gray-700 font-medium">{{ $item->product->qty_per_box ?? '—' }}</span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="999" class="w-16 px-2 py-1 border border-gray-300 rounded text-center" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="py-4 text-center">
                                            <span class="font-semibold text-gray-900">{{ ($item->product->qty_per_box ?? 1) * $item->quantity }}</span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-6 flex gap-4">
                            <a href="/" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">
                                Continue Shopping
                            </a>
                            <form action="{{ route('cart.clear') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-6 py-2 text-red-600 hover:text-red-800 font-medium transition">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Cart Items</h2>

                        <div class="space-y-3 mb-6">
                            <p class="flex justify-between text-gray-700">
                                <span class="font-semibold">Total Items:</span>
                                <span>{{ $cart->items->sum('quantity') }}</span>
                            </p>
                            <p class="flex justify-between text-gray-900 text-lg border-t border-gray-200 pt-3">
                                <span class="font-bold">Total Qty:</span>
                                <span class="font-bold">{{ $cart->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->quantity) }}</span>
                            </p>
                        </div>

                        @auth
                            <a href="{{ route('checkout') }}" class="w-full block text-center px-6 py-3 bg-brand hover:bg-brand-dark text-gray-900 font-bold rounded-lg shadow-md transition">
                                Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full block text-center px-6 py-3 bg-brand hover:bg-brand-dark text-gray-900 font-bold rounded-lg shadow-md transition">
                                Login to Checkout
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
                <p class="text-gray-600 mb-6">Add some products to get started!</p>
                <a href="/" class="inline-block px-6 py-3 bg-brand hover:bg-brand-dark text-gray-900 font-bold rounded-lg shadow-md transition">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
@endsection
