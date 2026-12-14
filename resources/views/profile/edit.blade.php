@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <a href="{{ route('profile.index') }}" class="text-brand-text hover:text-gray-900 font-semibold mb-4 inline-block">← Back to Profile</a>
            <h1 class="text-4xl font-bold text-gray-900">Edit Profile</h1>
            <p class="text-gray-600 mt-2">Update your account information</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mobile_number" class="block text-sm font-semibold text-gray-700 mb-2">Mobile Number</label>
                    <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', Auth::user()->mobile_number) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('mobile_number') border-red-500 @enderror">
                    @error('mobile_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-2">Company Name</label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name', Auth::user()->company_name) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('company_name') border-red-500 @enderror">
                    @error('company_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gst_number" class="block text-sm font-semibold text-gray-700 mb-2">GST Number</label>
                    <input type="text" id="gst_number" name="gst_number" value="{{ old('gst_number', Auth::user()->gst_number) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('gst_number') border-red-500 @enderror">
                    @error('gst_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="delivery_address" class="block text-sm font-semibold text-gray-700 mb-2">Delivery Address</label>
                    <textarea id="delivery_address" name="delivery_address" rows="5"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition @error('delivery_address') border-red-500 @enderror">{{ old('delivery_address', Auth::user()->delivery_address) }}</textarea>
                    @error('delivery_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                        Save Changes
                    </button>
                    <a href="{{ route('profile.index') }}" class="flex-1 px-4 py-3 bg-gray-300 hover:bg-gray-400 text-gray-900 rounded-lg text-center font-semibold transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
