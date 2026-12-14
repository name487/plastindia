@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <img src="/logo.jpeg" alt="Plast India Logo" class="h-16 w-auto mx-auto mb-4">
                <h2 class="text-3xl font-bold text-gray-900">Create your account</h2>
                <p class="text-gray-500 text-sm mt-2">Join us to start ordering premium products</p>
            </div>

            <form id="registerForm" action="{{ route('register.post') }}" method="POST" class="grid grid-cols-2 gap-6">
                @csrf

                <!-- Name Field -->
                <div class="col-span-1">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="col-span-1">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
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

                <!-- Mobile Number Field -->
                <div class="col-span-1">
                    <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-2">Mobile Number <span class="text-red-500">*</span></label>
                    <input type="tel"
                           id="mobile_number"
                           name="mobile_number"
                           value="{{ old('mobile_number') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('mobile_number') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="Enter your mobile number"
                           required>
                    @error('mobile_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GST Number Field -->
                <div class="col-span-1">
                    <label for="gst_number" class="block text-sm font-medium text-gray-700 mb-2">GST Number</label>
                    <input type="text"
                           id="gst_number"
                           name="gst_number"
                           value="{{ old('gst_number') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('gst_number') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="e.g., 27ABCDE1234F2Z0">
                    @error('gst_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="col-span-1">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password <span class="text-red-500">*</span></label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="w-full px-4 py-2 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation Field -->
                <div class="col-span-1">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           required>
                </div>

                <!-- Company Name Field -->
                <div class="col-span-1">
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                    <input type="text"
                           id="company_name"
                           name="company_name"
                           value="{{ old('company_name') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('company_name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="Your Company Name">
                    @error('company_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Complete Address Field -->
                <div class="col-span-2">
                    <label for="complete_address" class="block text-sm font-medium text-gray-700 mb-2">Complete Address</label>
                    <textarea id="complete_address"
                              name="complete_address"
                              rows="3"
                              class="w-full px-4 py-2 border {{ $errors->has('complete_address') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                              placeholder="Enter your complete address">{{ old('complete_address') }}</textarea>
                    @error('complete_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Delivery Address Field -->
                <div class="col-span-2">
                    <label for="delivery_address" class="block text-sm font-medium text-gray-700 mb-2">Delivery Address</label>
                    <textarea id="delivery_address"
                              name="delivery_address"
                              rows="3"
                              class="w-full px-4 py-2 border {{ $errors->has('delivery_address') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                              placeholder="Enter your delivery address">{{ old('delivery_address') }}</textarea>
                    @error('delivery_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Captcha Field -->
                <div class="col-span-2">
                    <label for="captcha" class="block text-sm font-medium text-gray-700 mb-2">
                        Security Check <span class="text-red-500">*</span> &mdash; What is {{ $captchaA }} + {{ $captchaB }}?
                    </label>
                    <input type="number"
                           id="captcha"
                           name="captcha"
                           inputmode="numeric"
                           autocomplete="off"
                           class="w-full px-4 py-2 border {{ $errors->has('captcha') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="Enter the answer to the sum above"
                           required>
                    @error('captcha')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        id="registerSubmitBtn"
                        class="col-span-2 w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-3 rounded-lg transition text-lg disabled:opacity-60 disabled:cursor-not-allowed">
                    Create Account
                </button>
            </form>

            <!-- Sign In Link -->
            <p class="text-center text-gray-600 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-brand-text hover:text-gray-900 font-medium">Sign in</a>
            </p>
        </div>
    </div>

    <script>
        // Prevent double submission: disable the button once the form is
        // actually submitted (fires only after HTML5 validation passes).
        document.getElementById('registerForm').addEventListener('submit', function () {
            var btn = document.getElementById('registerSubmitBtn');
            btn.disabled = true;
            btn.textContent = 'Creating Account...';
        });
    </script>
@endsection
