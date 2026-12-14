@extends('layouts.app')

@section('title', 'My Orders')
<style>
    .bg-gray-50.rounded-lg.overflow-x-auto {
    overflow-y: auto;
}
    </style>
@section('content')
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-gray-900">Order History</h1>
                <p class="text-gray-600 mt-2">Manage and track all your orders</p>
            </div>

            @if($orders->count() > 0)
                <!-- Orders Table (Desktop) -->
                <div class="hidden md:block bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b-2 border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Order ID</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Items</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Total Qty</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-gray-600">{{ $order->created_at->format('d M, Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-semibold">
                                                {{ $order->items->count() }} item(s)
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-block px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold">
                                                {{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->quantity) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-block px-4 py-2 text-xs font-bold rounded-full
                                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                                                @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                                @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex gap-2 justify-center">
                                                <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold transition">
                                                    View
                                                </a>
                                                @if(in_array($order->status, ['pending', 'confirmed']))
                                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?');" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded font-semibold transition border border-red-200">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Orders Cards (Mobile) -->
                <div class="md:hidden space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
                            <div class="p-6">
                                <!-- Header -->
                                <div class="flex justify-between items-start mb-4 pb-4 border-b border-gray-200">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900">{{ $order->order_number }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                    </div>
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                                        @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                        @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                                <!-- Items -->
                                <div class="mb-4 pb-4 border-b border-gray-200">
                                    <p class="text-sm text-gray-700"><span class="font-semibold">Items:</span> {{ $order->items->count() }} product(s)</p>
                                    <p class="text-sm text-gray-700 mt-1"><span class="font-semibold">Total Qty:</span> {{ $order->items->sum(fn($item) => ($item->product->qty_per_box ?? 1) * $item->quantity) }}</p>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="flex-1 px-4 py-2 text-center text-sm bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold transition">
                                        View Details
                                    </a>
                                    @if(in_array($order->status, ['pending', 'confirmed']))
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="flex-1" onsubmit="return confirm('Cancel this order?');">
                                            @csrf
                                            <button type="submit" class="w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded font-semibold transition border border-red-200">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-lg p-16 text-center">
                    <div class="mb-6">
                        <svg class="w-24 h-24 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m0 0l8-4m0 0l8 4m0 0v10l-8 4m0-10L4 7m8 4v10m8-10l-8 4m0 0l-8-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No Orders Yet</h3>
                    <p class="text-gray-600 mb-8 text-lg">You haven't placed any orders yet. Start exploring our products and place your first order!</p>
                    <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold shadow-md transition transform hover:scale-105">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
