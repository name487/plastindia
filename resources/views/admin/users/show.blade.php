@extends('layouts.admin')

@section('title', 'User Details - ' . $user->name)

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="text-gray-600 mt-1">Joined {{ $user->created_at->format('d M Y') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                Edit User
            </a>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition">
                Back to Users
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- User Info -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">User Information</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="text-gray-900 font-semibold">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Phone</p>
                    <p class="text-gray-900 font-semibold">{{ $user->mobile_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Company</p>
                    <p class="text-gray-900 font-semibold">{{ $user->company_name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">GST Number</p>
                    <p class="text-gray-900 font-semibold">{{ $user->gst_number ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <span class="inline-block px-3 py-1 text-sm font-bold rounded-lg mt-1 {{ $user->is_active ? 'bg-green-100 text-green-900' : 'bg-red-100 text-red-900' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Statistics</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Total Orders</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $user->orders->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Spent</p>
                    <p class="text-2xl font-bold text-gray-900">₹{{ number_format($user->orders->sum('total_amount'), 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Address</h3>
            <p class="text-gray-700 whitespace-pre-line text-sm">{{ $user->delivery_address ?? 'Not provided' }}</p>
        </div>
    </div>

    <!-- Order History -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Order History</h3>

        @if($user->orders->count())
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Order #</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Amount</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Items</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->orders->sortByDesc('created_at') as $order)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-3 py-1 text-sm font-bold rounded-lg
                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-900
                                        @elseif($order->status === 'confirmed') bg-blue-100 text-blue-900
                                        @elseif($order->status === 'shipped') bg-purple-100 text-purple-900
                                        @elseif($order->status === 'delivered') bg-green-100 text-green-900
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-900
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $order->items->count() }} item{{ $order->items->count() !== 1 ? 's' : '' }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-6">No orders yet</p>
        @endif
    </div>
</div>
@endsection
