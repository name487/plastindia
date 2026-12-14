@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $filters['status'] === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="shipped" {{ $filters['status'] === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $filters['status'] === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $filters['status'] === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Payment Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Payment</label>
                    <select name="payment_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" {{ $filters['payment_status'] === 'all' ? 'selected' : '' }}>All</option>
                        <option value="paid" {{ $filters['payment_status'] === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ $filters['payment_status'] === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    </select>
                </div>

                <!-- Customer Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Customer</label>
                    <div class="relative">
                        <input type="text" id="customerSearch" placeholder="Search customer..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="hidden" id="user_id" name="user_id" value="{{ $filters['user_id'] }}">
                        <div id="customerDropdown" class="absolute top-full left-0 right-0 bg-white border border-gray-300 border-t-0 rounded-b-lg shadow-lg hidden max-h-48 overflow-y-auto z-10">
                            <!-- Results will be populated here -->
                        </div>
                    </div>
                </div>

                <!-- From Date -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">From Date</label>
                    <input type="date" name="from_date" value="{{ $filters['from_date'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- To Date -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">To Date</label>
                    <input type="date" name="to_date" value="{{ $filters['to_date'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Apply Filters
                </button>
                <a href="{{ route('admin.orders.index') }}" class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    @if($orders->count())
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Order #</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Customer</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Amount</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Date</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-semibold text-gray-900">
                                {{ $order->order_number }}
                                @include('orders._payment_badge')
                                @if($order->isPaidBackorder())
                                    <span class="block text-[11px] font-normal text-gray-500">Backorder</span>
                                @elseif($order->notes)
                                    <span class="block text-[11px] font-normal text-amber-600">Short supply</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-700">
                                <span class="block">{{ $order->user?->name }}</span>
                                <span class="text-sm text-gray-500">{{ $order->user?->email }}</span>
                            </td>
                            <td class="px-6 py-3 font-semibold text-gray-900">
                                ₹{{ number_format($order->grandTotal(), 2) }}
                                <span class="block text-[11px] font-normal text-gray-400">incl. 18% GST</span>
                            </td>
                            <td class="px-6 py-3">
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
                            <td class="px-6 py-3 text-gray-700">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-3 text-center whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">View</a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="text-green-600 hover:text-green-800 font-semibold text-sm mr-3">Edit</a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete order {{ $order->order_number }}?\n\nThis will permanently remove the order and all its items. This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-lg">
            <p class="text-gray-500 text-lg">No orders found</p>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const customerSearch = document.getElementById('customerSearch');
    const customerDropdown = document.getElementById('customerDropdown');
    const userIdInput = document.getElementById('user_id');
    let searchTimeout;

    // Show dropdown when focused
    customerSearch.addEventListener('focus', function() {
        if (this.value.trim() === '') {
            performSearch('');
        } else {
            customerDropdown.classList.remove('hidden');
        }
    });

    // Perform search on input
    customerSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(this.value);
        }, 300);
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (event.target !== customerSearch && event.target !== customerDropdown) {
            customerDropdown.classList.add('hidden');
        }
    });

    function performSearch(query) {
        fetch(`{{ route('admin.orders.fetch-customers') }}?search=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(customers => {
                customerDropdown.innerHTML = '';

                if (customers.length === 0) {
                    customerDropdown.innerHTML = '<div class="px-3 py-2 text-sm text-gray-500">No customers found</div>';
                } else {
                    customers.forEach(customer => {
                        const option = document.createElement('div');
                        option.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer text-sm border-b border-gray-100';
                        option.innerHTML = `
                            <div class="font-semibold text-gray-900">${customer.name}</div>
                            <div class="text-xs text-gray-500">${customer.email}</div>
                        `;
                        option.addEventListener('click', function() {
                            customerSearch.value = `${customer.name} (${customer.email})`;
                            userIdInput.value = customer.id;
                            customerDropdown.classList.add('hidden');
                        });
                        customerDropdown.appendChild(option);
                    });
                }

                customerDropdown.classList.remove('hidden');
            })
            .catch(error => console.error('Error fetching customers:', error));
    }

    // Set initial display if customer is selected
    if (userIdInput.value) {
        fetch(`{{ route('admin.orders.fetch-customers') }}?search=`)
            .then(response => response.json())
            .then(customers => {
                const selected = customers.find(c => c.id == userIdInput.value);
                if (selected) {
                    customerSearch.value = `${selected.name} (${selected.email})`;
                }
            });
    }
});
</script>
@endsection
