@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">My Profile</h1>
            <p class="text-gray-600 mt-2">Manage your account information</p>
        </div>

        <!-- Profile Information -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="space-y-6">
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">Full Name</label>
                    <p class="text-lg text-gray-900 font-semibold mt-1">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">Email</label>
                    <p class="text-lg text-gray-900 font-semibold mt-1">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">Mobile Number</label>
                    <p class="text-lg text-gray-900 font-semibold mt-1">{{ Auth::user()->mobile_number ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">Company</label>
                    <p class="text-lg text-gray-900 font-semibold mt-1">{{ Auth::user()->company_name ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">GST Number</label>
                    <p class="text-lg text-gray-900 font-semibold mt-1">{{ Auth::user()->gst_number ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600 uppercase">Delivery Address</label>
                    <p class="text-lg text-gray-900 font-semibold whitespace-pre-line mt-1">{{ Auth::user()->delivery_address ?? 'Not provided' }}</p>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <a href="{{ route('profile.edit') }}" class="flex-1 px-4 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded-lg text-center font-semibold transition">
                    Edit Profile
                </a>
                <a href="{{ route('profile.change-password') }}" class="flex-1 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-center font-semibold transition">
                    Change Password
                </a>
            </div>
        </div>
    </div>
@endsection
