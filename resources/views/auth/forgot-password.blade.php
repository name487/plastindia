@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <img src="/logo.jpeg" alt="Plast India Logo" class="h-16 w-auto mx-auto mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Forgot Password</h2>
                <p class="text-gray-500 text-sm mt-1">Enter your email and we'll send you a new password.</p>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('password.send') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-2 rounded-lg transition">
                    Send New Password
                </button>
            </form>

            <p class="text-center text-gray-600 mt-6">
                <a href="{{ route('login') }}" class="text-brand-text hover:text-gray-900 font-medium">Back to Login</a>
            </p>
        </div>
    </div>
@endsection
