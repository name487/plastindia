@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <img src="/logo.jpeg" alt="Plast India Logo" class="h-16 w-auto mx-auto mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Sign in to your account</h2>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email Field -->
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

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="w-full px-4 py-2 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Forgot Password -->
                <div class="text-right">
                    <a href="{{ route('password.request') }}" class="text-sm text-brand-text hover:text-gray-900">Forgot password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-2 rounded-lg transition">
                    Sign in
                </button>
            </form>

            <!-- Sign Up Link -->
            <p class="text-center text-gray-600 mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-brand-text hover:text-gray-900 font-medium">Sign up</a>
            </p>
        </div>
    </div>
@endsection
