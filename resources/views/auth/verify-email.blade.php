@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-md">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-4 text-center">Verify Your Email</h1>

        @if (session('message'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-6">
            <p class="text-gray-700 mb-3">
                We've sent a verification link to:
            </p>
            <p class="font-semibold text-brand-text text-center mb-4">
                {{ auth()->user()->email }}
            </p>
            <p class="text-gray-600 text-sm">
                Click the link in the email to verify your account. The link expires in 24 hours.
            </p>
        </div>

        <div class="border-t pt-4">
            <p class="text-gray-600 text-sm mb-4">
                Didn't receive the email?
            </p>
            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-gray-900 font-bold py-2 px-4 rounded">
                    Resend Verification Email
                </button>
            </form>
        </div>

        <div class="border-t mt-4 pt-4">
            <p class="text-gray-600 text-sm mb-3">
                Wrong email address?
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded">
                    Logout & Try Again
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
