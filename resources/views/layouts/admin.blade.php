<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Plast India</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin: 0; padding: 0; background-color: white;">
    <div class="flex h-screen w-screen">
        <!-- Sidebar -->
        <div class="w-72 bg-gray-800 text-white flex flex-col h-screen overflow-hidden fixed left-0 top-0">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 px-6 py-6 border-b border-gray-700 flex-shrink-0">
                <div class="flex items-center gap-3 mb-1">
                    <div class="bg-purple-400 rounded-lg p-2">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold">Admin</h1>
                </div>
                <p class="text-purple-200 text-xs ml-11">Plast India Panel</p>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
                <!-- MAIN Section -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 pl-2">Main</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"></path>
                                <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h6v-3a1 1 0 011-1h6a1 1 0 011 1v10a1 1 0 01-1 1h-6a1 1 0 01-1-1v-3H4a1 1 0 01-1-1v-2zm11 1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm font-medium">Dashboard</span>
                        </a>
                    </div>
                </div>

                <!-- MANAGEMENT Section -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 pl-2">Management</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.products.index') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V3z"></path>
                                <path d="M3 8a1 1 0 011-1h12a1 1 0 011 1v8a1 1 0 01-1 1H4a1 1 0 01-1-1V8z"></path>
                            </svg>
                            <span class="text-sm font-medium">Products</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 00-1 1v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1v-1a1 1 0 00-1-1z"></path>
                            </svg>
                            <span class="text-sm font-medium">Categories</span>
                        </a>
                        <a href="{{ route('admin.colors.index') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.colors.*') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zm1 14a1 1 0 100-2 1 1 0 000 2zm5-1.757l4.9-4.9a2 2 0 000-2.828L13.485 5.1a2 2 0 00-2.828 0L10 5.757v8.486zM16 18H9.071l6-6H16a2 2 0 012 2v2a2 2 0 01-2 2z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm font-medium">Colors</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042L5.960 9H9a1 1 0 100-2H6.592l-.667-2.667A1.998 1.998 0 004.383 4H3a1 1 0 000 2h1.383l.667 2.667a1.998 1.998 0 001.949 1.333H9a3 3 0 013 3v1a1 1 0 001 1h1a1 1 0 100-2h-1v-1a3 3 0 00-3-3H6.592l-.667-2.667zM12 16a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span class="text-sm font-medium">Orders</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-purple-600' : 'hover:bg-gray-700' }} transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                            </svg>
                            <span class="text-sm font-medium">Users</span>
                        </a>
                    </div>
                </div>

                <!-- WEBSITE Section -->
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 pl-2">Website</h3>
                    <div class="space-y-2">
                        <a href="/" target="_blank"
                           class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 00-.5.735v8.485a.75.75 0 001.5 0V6.028a.75.75 0 00-.75-.528zM6.94 6.053c.645-.572 1.046-.856 1.599-.856.552 0 .954.284 1.599.856.742.656 1.748 1.711 3.286 1.711 1.538 0 2.544-1.055 3.286-1.71.645-.572 1.046-.857 1.599-.857.553 0 .954.285 1.599.857l1.07.947a.75.75 0 101.004-1.114l-1.071-.946c-.645-.572-1.046-.856-1.599-.856-.552 0-.954.284-1.599.856C15.604 6.71 14.597 7.765 13.059 7.765c-1.538 0-2.544-1.055-3.286-1.711-.645-.572-1.046-.857-1.599-.857-.552 0-.954.285-1.599.857-.742.656-1.748 1.71-3.286 1.71-1.538 0-2.544-1.055-3.286-1.71A.75.75 0 113.035 4.14c.645.572 1.046.856 1.599.856.552 0 .954-.284 1.599-.856.742-.656 1.748-1.711 3.286-1.711 1.538 0 2.544 1.055 3.286 1.711.645.572 1.046.857 1.599.857.553 0 .954-.285 1.599-.857l1.071.945a.75.75 0 101.004-1.113l-1.07-.947zM6.94 12.053c.645-.572 1.046-.856 1.599-.856.552 0 .954.284 1.599.856.742.656 1.748 1.711 3.286 1.711 1.538 0 2.544-1.055 3.286-1.71.645-.572 1.046-.857 1.599-.857.553 0 .954.285 1.599.857l1.07.947a.75.75 0 101.004-1.114l-1.071-.946c-.645-.572-1.046-.856-1.599-.856-.552 0-.954.284-1.599.856-1.742 1.711-2.748 1.711-4.286 1.711-1.538 0-2.544-1.055-3.286-1.71-.645-.572-1.046-.857-1.599-.857-.552 0-.954.285-1.599.857-.742.656-1.748 1.71-3.286 1.71-1.538 0-2.544-1.055-3.286-1.71A.75.75 0 113.035 10.14c.645.572 1.046.856 1.599.856.552 0 .954-.284 1.599-.856.742-.656 1.748-1.711 3.286-1.711 1.538 0 2.544 1.055 3.286 1.711.645.572 1.046.857 1.599.857.553 0 .954-.285 1.599-.857l1.071.945a.75.75 0 101.004-1.113l-1.07-.947z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm font-medium">View Website</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Logout -->
            <div class="border-t border-gray-700 p-4 flex-shrink-0">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 015.25 2h5.5A2.25 2.25 0 013 4.25v11.5A2.25 2.25 0 015.25 20h5.5A2.25 2.25 0 0113 17.75v-11.5A2.25 2.25 0 0110.75 2h-5.5zm9 1a.75.75 0 00-.75.75v9.5a.75.75 0 101.5 0v-9.5a.75.75 0 00-.75-.75z" clip-rule="evenodd"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="ml-72 flex-1 flex flex-col h-screen overflow-hidden">
            <!-- Top Bar -->
            <div class="bg-white border-b border-gray-200 px-8 py-4 flex-shrink-0 shadow-sm">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page_title', 'Dashboard')</h2>
                    <div class="text-sm text-gray-600">
                        Welcome, {{ Auth::guard('admin')->user()->name }}
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-green-50 border-b border-green-200 px-8 py-4 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="ml-auto text-green-600 hover:text-green-800">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-b border-red-200 px-8 py-4 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="ml-auto text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Content Area - Full Height -->
            <div class="flex-1 overflow-auto bg-white">
                <div class="min-h-full p-8">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
