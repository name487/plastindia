@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit User</h1>
        <a href="{{ route('admin.users.show', $user) }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition">
            Back
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow max-w-2xl">
        <p class="text-gray-600 mb-6">User: <strong>{{ $user->name }}</strong></p>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Basic Information</h3>
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mobile_number" class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                        <input type="tel" name="mobile_number" id="mobile_number" value="{{ old('mobile_number', $user->mobile_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('mobile_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Company Information -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Company Information</h3>
                <div class="space-y-4">
                    <div>
                        <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-2">Company Name</label>
                        <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $user->company_name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('company_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gst_number" class="block text-sm font-semibold text-gray-700 mb-2">GST Number</label>
                        <input type="text" name="gst_number" id="gst_number" value="{{ old('gst_number', $user->gst_number) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('gst_number')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Address</h3>
                <div class="space-y-4">
                    <div>
                        <label for="delivery_address" class="block text-sm font-semibold text-gray-700 mb-2">Delivery Address</label>
                        <textarea name="delivery_address" id="delivery_address" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('delivery_address', $user->delivery_address) }}</textarea>
                        @error('delivery_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Status</h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                        <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                            Active User
                        </label>
                    </div>
                    <p class="text-gray-500 text-xs">Inactive users cannot log in to the website</p>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                    Save Changes
                </button>
                <a href="{{ route('admin.users.show', $user) }}" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-900 font-bold rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
