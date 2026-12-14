<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Plast India - Online Order') - Plast India</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (min-width: 1024px) {
            .lg\:px-8 {
                padding-left: 0rem;
                padding-right: 0rem;
            }
        }

        /* Ensure dropdown is hidden by default */
        #userDropdown {
            display: none !important;
        }

        /* Show dropdown when it has the show class */
        #userDropdown.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
    </style>
</head>
<body class="bg-white">
    <!-- Navigation -->
    <!--<nav class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-100">-->
    <!--    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">-->
    <!--        <div class="flex justify-between items-center h-16 md:h-20">-->
                <!-- Logo -->
    <!--            <div class="flex items-center gap-2 md:gap-3">-->
    <!--                <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 hover:opacity-80 transition">-->
    <!--                    <img src="/logo.jpeg" alt="Plast India Logo" class="h-10 md:h-14 w-auto">-->
    <!--                    <div class="hidden sm:block">-->
    <!--                        <span class="text-lg md:text-2xl font-bold text-gray-900">Plast India</span>-->
    <!--                        <p class="hidden md:block text-xs text-gray-500 font-semibold">Premium Products</p>-->
    <!--                    </div>-->
    <!--                </a>-->
    <!--            </div>-->

                <!-- Menu Links -->
    <!--            <div class="hidden md:flex items-center gap-12">-->
    <!--                <a href="{{ route('home') }}" class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">Home</a>-->
    <!--                <a href="{{ route('about') }}" class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">About Us</a>-->
    <!--                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">Contact Us</a>-->
    <!--            </div>-->

                <!-- Auth Links & Cart -->
    <!--            <div class="flex items-center gap-2 md:gap-4">-->
                    <!-- Cart Link -->
    <!--                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-brand-text font-semibold transition relative" id="cartLink" style="display: inline-block;">-->
    <!--                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: block;">-->
    <!--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>-->
    <!--                    </svg>-->
    <!--                    @if($cartCount > 0)-->
    <!--                        <span id="cartCount" class="absolute -top-3 -right-3 bg-red-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center" style="display: flex;">{{ $cartCount }}</span>-->
    <!--                    @else-->
    <!--                        <span id="cartCount" class="absolute -top-3 -right-3 bg-red-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center" style="display: none;">0</span>-->
    <!--                    @endif-->
    <!--                </a>-->

    <!--                @auth-->
    <!--                    <div class="flex items-center gap-2 md:gap-4">-->
    <!--                        <div class="relative" id="userMenu">-->
    <!--                            <button id="userMenuBtn" class="text-gray-700 hover:text-brand-text font-semibold transition flex items-center gap-1 md:gap-2 text-sm md:text-base">-->
    <!--                                <span class="hidden md:inline">{{ Auth::user()->name }}</span>-->
    <!--                                <span class="md:hidden">{{ substr(Auth::user()->name, 0, 1) }}</span>-->
    <!--                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">-->
    <!--                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>-->
    <!--                                </svg>-->
    <!--                            </button>-->
    <!--                            <div id="userDropdown" class="absolute right-0 w-48 mt-2 bg-white rounded-lg shadow-lg opacity-0 invisible transition z-50">-->
    <!--                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 first:rounded-t-lg">My Account</a>-->
    <!--                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>-->
    <!--                                <form action="{{ route('logout') }}" method="POST" class="inline">-->
    <!--                                    @csrf-->
    <!--                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 last:rounded-b-lg">-->
    <!--                                        Logout-->
    <!--                                    </button>-->
    <!--                                </form>-->
    <!--                            </div>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                @else-->
    <!--                    <a href="{{ route('login') }}" class="hidden md:inline px-6 py-2 text-gray-700 hover:text-brand-text font-semibold transition">-->
    <!--                        Login-->
    <!--                    </a>-->
    <!--                    <a href="{{ route('register') }}" class="px-3 md:px-6 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded-lg text-xs md:text-sm font-semibold shadow-md transition">-->
    <!--                        Sign Up-->
    <!--                    </a>-->
    <!--                @endauth-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</nav>-->
    <nav class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">

                <div class="flex items-center gap-2 md:gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 hover:opacity-80 transition">
                        <img src="/logo.jpeg" alt="Plast India Logo" class="h-20 md:h-20 w-auto">
                        <div class="hidden sm:block">
                            <span class="text-lg md:text-2xl font-bold text-gray-900">Plast India</span>
                            <p class="hidden md:block text-xs text-gray-500 font-semibold">Premium Products</p>
                        </div>
                    </a>
                </div>


                <div class="hidden md:flex items-center gap-12">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">Home</a>
                    <a href="{{ route('about') }}"
                        class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">About
                        Us</a>
                    <a href="{{ route('contact') }}"
                        class="text-gray-700 hover:text-brand-text font-semibold transition text-sm lg:text-base">Contact
                        Us</a>
                </div>


                <div class="flex items-center gap-2 md:gap-4">

                    <a href="{{ route('cart.index') }}"
                        class="text-gray-700 hover:text-brand-text font-semibold transition relative" id="cartLink"
                        style="display: inline-block;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            style="display: block;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        @if($cartCount > 0)
                        <span id="cartCount"
                            class="absolute -top-3 -right-3 bg-red-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center"
                            style="display: flex;">{{ $cartCount }}</span>
                        @else
                        <span id="cartCount"
                            class="absolute -top-3 -right-3 bg-red-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center"
                            style="display: none;">0</span>
                        @endif
                    </a>

                    @auth
                    <div class="flex items-center gap-2 md:gap-4">
                        <div class="relative" id="userMenu">
                            <button id="userMenuBtn"
                                class="text-gray-700 hover:text-brand-text font-semibold transition flex items-center gap-1 md:gap-2 text-sm md:text-base">
                                <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                                <span class="md:hidden">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <div id="userDropdown"
                                class="absolute right-0 w-48 mt-2 bg-white rounded-lg shadow-lg opacity-0 invisible transition z-50">
                                <a href="{{ route('profile.index') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 first:rounded-t-lg">My
                                    Account</a>
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 last:rounded-b-lg">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}"
                        class="px-3 md:px-6 py-2 text-gray-700 hover:text-brand-text font-semibold transition text-xs md:text-sm">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-3 md:px-6 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded-lg text-xs md:text-sm font-semibold shadow-md transition">
                        Sign Up
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div id="alerts" class="fixed top-40 right-4 z-50 space-y-3">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-red-800">Please fix the following errors:</h3>
                        <ul class="text-sm text-red-700 mt-1 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in" id="successAlert">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-green-800">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-600 hover:text-green-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('successAlert');
                    if (alert) {
                        alert.style.animation = 'slide-out 0.3s ease-in forwards';
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 3000);
            </script>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-red-800">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-yellow-800">{{ session('warning') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-yellow-600 hover:text-yellow-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('message'))
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-brand-text flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zm5 0a1 1 0 11-2 0 1 1 0 012 0zm4 0a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-blue-800">{{ session('message') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-brand-text hover:text-gray-900 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <style>
        @keyframes slide-in {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slide-out {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <!--<footer class="border-t border-gray-200 bg-gray-50 mt-24">-->
    <!--    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">-->
    <!--        <div class="flex flex-col md:flex-row justify-between items-center gap-4">-->
    <!--            <p class="text-gray-600 text-sm">&copy; 2026 Plast India. All rights reserved.</p>-->
    <!--            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm">-->
    <!--                <a href="{{ route('about') }}" class="text-gray-600 hover:text-brand-text transition">About Us</a>-->
    <!--                <span class="text-gray-300">|</span>-->
    <!--                <a href="{{ route('contact') }}" class="text-gray-600 hover:text-brand-text transition">Contact Us</a>-->
    <!--                <span class="text-gray-300">|</span>-->
    <!--                <a href="{{ route('privacy') }}" class="text-gray-600 hover:text-brand-text transition">Privacy Policy</a>-->
    <!--                <span class="text-gray-300">|</span>-->
    <!--                <a href="{{ route('terms') }}" class="text-gray-600 hover:text-brand-text transition">Terms & Conditions</a>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</footer>-->
    <footer class="bg-gray-100 text-gray-900 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

                <div class="space-y-4">
                    <h2 class="text-black text-2xl font-bold tracking-tight">About Company</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        It was established in the year 1981 by Mr. Sharad M. Jaswani & Mr. Paras M. Jaswani. Their vast
                        experience and remarkable leadership qualities have always motivated the personnel to work with
                        dedication and make their organization stand as a top ranking in the Industrial Plastic Raw
                        Materials Supplier & Plastic Molded Articles.
                    </p>
                </div>

                <div>
                    <h3 class="text-black font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-brand-text transition-colors">About Us</a>
                        </li>
                        <li><a href="{{ route('contact') }}" class="hover:text-brand-text transition-colors">Contact
                                Us</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-brand-text transition-colors">Home</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-black font-semibold mb-6">Support</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('privacy') }}" class="hover:text-brand-text transition-colors">Privacy
                                Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-brand-text transition-colors">Terms &
                                Conditions</a></li>

                    </ul>
                </div>

                <div class="space-y-4 text-sm">
                    <h3 class="text-black font-semibold mb-6">Reach Us</h3>
                    <p class="text-gray-700">C-29/F, Malad Industrial Unit Co-Op. Society,<br>Malad (West), Mumbai,
                        400064</p>
                    <p class="text-brand-text font-medium">+91-9819715788</p>
                    <h4 class="text-black font-semibold mb-3">Download App</h4>

                    @php
                        $androidAppUrl = config('app.android_app_url') ?: asset('downloads/greenmedia-app.apk');
                        $androidIsApk = str_ends_with(strtolower(parse_url($androidAppUrl, PHP_URL_PATH) ?? ''), '.apk');
                        $iosAppUrl = config('app.ios_app_url');
                    @endphp

                    <div class="space-y-3">
                        {{-- Android --}}
                        <a href="{{ $androidAppUrl }}" @if ($androidIsApk) download @else target="_blank" rel="noopener" @endif
                            class="flex items-center gap-3 px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-white transition-colors" style="max-width: 15rem;">
                            <svg class="w-6 h-6 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.6 9.48l1.84-3.18a.38.38 0 00-.66-.38l-1.87 3.23A11.4 11.4 0 0012 8.08c-1.79 0-3.47.39-4.91 1.07L5.22 5.92a.38.38 0 10-.66.38l1.84 3.18A10.78 10.78 0 001 18h22a10.78 10.78 0 00-5.4-8.52zM7 15.25a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5zm10 0a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5z"/>
                            </svg>
                            <span class="flex flex-col">
                                <span class="text-xs text-gray-400">{{ $androidIsApk ? 'Download APK for' : 'Get it on' }}</span>
                                <span class="text-sm font-semibold">Android</span>
                            </span>
                        </a>

                        {{-- iOS --}}
                        @if ($iosAppUrl)
                            <a href="{{ $iosAppUrl }}" target="_blank" rel="noopener"
                                class="flex items-center gap-3 px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-white transition-colors" style="max-width: 15rem;">
                        @else
                            <span aria-disabled="true" title="The iOS app is coming soon"
                                class="flex items-center gap-3 px-4 py-2 rounded-lg bg-gray-200 text-gray-500 border border-gray-300" style="max-width: 15rem; cursor: not-allowed;">
                        @endif
                            <svg class="w-6 h-6 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16.37 12.6c-.02-2.3 1.88-3.4 1.96-3.46-1.07-1.56-2.73-1.78-3.32-1.8-1.41-.14-2.76.83-3.47.83-.72 0-1.82-.81-2.99-.79a4.43 4.43 0 00-3.75 2.27c-1.6 2.77-.41 6.87 1.15 9.12.76 1.1 1.67 2.33 2.86 2.29 1.15-.05 1.58-.74 2.97-.74 1.38 0 1.78.74 2.99.72 1.24-.02 2.02-1.12 2.77-2.22.87-1.27 1.23-2.51 1.25-2.57-.03-.01-2.39-.92-2.42-3.65zM14.1 5.86c.63-.77 1.06-1.83.94-2.9-.91.04-2.02.61-2.67 1.37-.59.68-1.1 1.77-.96 2.81 1.01.08 2.05-.52 2.69-1.28z"/>
                            </svg>
                            <span class="flex flex-col">
                                <span class="text-xs {{ $iosAppUrl ? 'text-gray-400' : 'text-gray-500' }}">{{ $iosAppUrl ? 'Download on the' : 'Coming soon on the' }}</span>
                                <span class="text-sm font-semibold">App Store (iOS)</span>
                            </span>
                        @if ($iosAppUrl)
                            </a>
                        @else
                            </span>
                        @endif
                    </div>
                </div>
            </div>


            <div
                class="mt-8 pt-4 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500">
                <p>&copy; 2026 Plast India Packaging Pvt. Ltd. All rights reserved.</p>
                <p>Designed by Green Media Technology</p>
            </div>
        </div>
    </footer>

    <script>
        // User menu dropdown toggle (click instead of hover)
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        const userMenu = document.getElementById('userMenu');

        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('show');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!userMenu.contains(e.target)) {
                    userDropdown.classList.remove('show');
                }
            });
        }

        // Update cart count dynamically
        function updateCartCount() {
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(data => {
                    updateCartBadge(data.count);
                })
                .catch(error => console.error('Error updating cart count:', error));
        }

        function updateCartBadge(count) {
            const badge = document.getElementById('cartCount');
            if (badge) {
                badge.textContent = count;
                if (count > 0) {
                    badge.style.display = 'flex';
                    badge.classList.remove('hidden');
                } else {
                    badge.style.display = 'none';
                    badge.classList.add('hidden');
                }
                console.log('Updated badge to:', count);
            } else {
                console.log('Badge element not found!');
            }
        }

        // Listen for form submissions (add to cart)
        document.addEventListener('submit', function(e) {
            // Check if the form is adding to cart
            if (e.target.action && e.target.action.includes('/cart/add/')) {
                // Wait for response and update cart count
                setTimeout(updateCartCount, 500);
            }
        });

        // Update cart count immediately (script is at end of body)
        console.log('Initializing cart count...');
        const initBadge = document.getElementById('cartCount');
        console.log('Badge element on init:', initBadge);
        updateCartCount();
    </script>
</body>
</html>
