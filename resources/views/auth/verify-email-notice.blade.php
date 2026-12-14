@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-2xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-brand-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Verify Your Email</h1>
            <p class="text-gray-600">One last step to activate your account</p>
        </div>

        @if (session('message'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-6">
            <p class="text-gray-700 text-sm leading-relaxed">
                We've sent a verification email to:
            </p>
            <p class="font-bold text-brand-text text-center text-lg my-3">
                {{ $email ?? 'your email address' }}
            </p>
            <p class="text-gray-600 text-sm">
                Click the link in the email to verify your account. The link expires in 24 hours.
            </p>
        </div>

        <div class="space-y-4">
            <div>
                <p class="text-gray-600 text-sm mb-3 font-medium">
                    Didn't receive the email?
                </p>
                <form method="POST" action="{{ route('verification.resend') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email ?? '' }}">
                    <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-gray-900 font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Resend Verification Email
                    </button>
                </form>
            </div>

            <div class="border-t pt-4">
                <p class="text-gray-600 text-sm mb-3">
                    Already verified?
                </p>
                <a href="{{ route('login') }}" class="w-full block text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-200">
                    Go to Login
                </a>
            </div>
        </div>

        <p class="text-gray-500 text-xs text-center mt-6">
            Having trouble? <a href="/" class="text-brand-text hover:underline">Contact support</a>
        </p>
    </div>
</div>
@endsection
