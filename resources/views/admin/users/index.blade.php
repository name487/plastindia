@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Users</h1>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form action="{{ route('admin.users.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" placeholder="Name, email, or phone..." value="{{ $filters['search'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>All Users</option>
                        <option value="active" {{ $filters['status'] === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $filters['status'] === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Apply Filters
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    @if($users->count())
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Name</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Phone</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-700">Orders</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Joined</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $user->email }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $user->mobile_number ?? '-' }}</td>
                            <td class="px-6 py-3 text-center font-semibold text-gray-900">{{ $user->orders_count }}</td>
                            <td class="px-6 py-3 text-center">
                                <span class="inline-block px-3 py-1 text-sm font-bold rounded-lg {{ $user->is_active ? 'bg-green-100 text-green-900' : 'bg-red-100 text-red-900' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-700">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-3 text-center">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">View</a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-green-600 hover:text-green-800 font-semibold text-sm">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-lg">
            <p class="text-gray-500 text-lg">No users found</p>
        </div>
    @endif
</div>
@endsection
