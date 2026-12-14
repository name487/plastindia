@extends('layouts.app')

@section('title', 'Account Created')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8 text-center">
            <!-- Success Icon -->
            <div class="mb-6 flex justify-center">
                <div class="rounded-full bg-green-100 p-4">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Success Message -->
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Account Created Successfully!</h2>
            <p class="text-gray-600 text-sm mb-6">
                Your account has been created. You can now log in to start ordering premium products from Plast India.
            </p>

            <!-- Account Details Summary -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 text-left">
                <p class="text-sm text-gray-700 mb-2">
                    <span class="font-semibold text-gray-900">Name:</span> {{ Auth::user()->name }}
                </p>
                <p class="text-sm text-gray-700">
                    <span class="font-semibold text-gray-900">Email:</span> {{ Auth::user()->email }}
                </p>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('home') }}"
               class="w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-3 rounded-lg transition text-lg mb-3 block">
                Start Shopping
            </a>

            <!-- Secondary Link -->
            <p class="text-center text-gray-600 text-sm">
                Already want to check your orders?
                <a href="{{ route('orders.index') }}" class="text-brand-text hover:text-gray-900 font-medium">View Orders</a>
            </p>
        </div>
    </div>
@endsection
