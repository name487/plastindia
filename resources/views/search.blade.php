@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
    <!-- Search Header -->
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-5xl font-bold mb-2">Search Results</h1>
            <p class="text-blue-100 text-lg">
                @if($query)
                    Found results for "<strong>{{ $query }}</strong>"
                @else
                    Browse all products
                @endif
            </p>
        </div>
    </div>

    <!-- Search & Layout Section -->
    <div class="bg-gray-50" style="padding-top: 85px; padding-bottom: 15px;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-row gap-4 items-center justify-between">
                <!-- Layout Switcher Left Side -->
                <div class="flex gap-2 border border-gray-300 rounded-lg p-2 bg-gray-50">
                    <button onclick="setLayout(1)" class="layout-btn px-3 py-2 rounded text-sm font-semibold bg-brand text-gray-900 transition hover:bg-brand-dark" data-layout="1" title="List View - 1 per row">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="4" rx="1"></rect>
                            <rect x="3" y="9" width="18" height="4" rx="1"></rect>
                            <rect x="3" y="15" width="18" height="4" rx="1"></rect>
                        </svg>
                    </button>
                    <button onclick="setLayout(2)" class="layout-btn px-3 py-2 rounded text-sm font-semibold text-gray-600 hover:bg-gray-100 transition" data-layout="2" title="2 per row">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="8" height="8" rx="1"></rect>
                            <rect x="13" y="3" width="8" height="8" rx="1"></rect>
                            <rect x="3" y="13" width="8" height="8" rx="1"></rect>
                            <rect x="13" y="13" width="8" height="8" rx="1"></rect>
                        </svg>
                    </button>
                    <button onclick="setLayout(3)" class="layout-btn px-3 py-2 rounded text-sm font-semibold text-gray-600 hover:bg-gray-100 transition" data-layout="3" title="3 per row">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="2" y="3" width="6" height="8" rx="0.5"></rect>
                            <rect x="9" y="3" width="6" height="8" rx="0.5"></rect>
                            <rect x="16" y="3" width="6" height="8" rx="0.5"></rect>
                            <rect x="2" y="13" width="6" height="8" rx="0.5"></rect>
                            <rect x="9" y="13" width="6" height="8" rx="0.5"></rect>
                            <rect x="16" y="13" width="6" height="8" rx="0.5"></rect>
                        </svg>
                    </button>
                    <button onclick="setLayout(4)" class="layout-btn px-3 py-2 rounded text-sm font-semibold text-gray-600 hover:bg-gray-100 transition" data-layout="4" title="4 per row">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="5" height="5" rx="0.5"></rect>
                            <rect x="9" y="2" width="5" height="5" rx="0.5"></rect>
                            <rect x="16" y="2" width="5" height="5" rx="0.5"></rect>
                            <rect x="23" y="2" width="5" height="5" rx="0.5"></rect>
                            <rect x="2" y="9" width="5" height="5" rx="0.5"></rect>
                            <rect x="9" y="9" width="5" height="5" rx="0.5"></rect>
                            <rect x="16" y="9" width="5" height="5" rx="0.5"></rect>
                            <rect x="23" y="9" width="5" height="5" rx="0.5"></rect>
                        </svg>
                    </button>
                </div>

                <!-- Search Box Right Side -->
                <form action="{{ route('products.search') }}" method="GET" class="flex gap-2">
                    <input
                        type="text"
                        name="q"
                        placeholder="Search products..."
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-48"
                        value="{{ $query }}"
                    >
                    <button type="submit" class="px-6 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded-lg text-sm font-semibold transition">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Products Section with Categories Sidebar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top: 10px; padding-bottom: 42px;">
        <div class="flex gap-6">
            <!-- Categories Sidebar -->
            @if($categories->count() > 0)
                <div class="hidden lg:block w-72 flex-shrink-0">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 sticky top-24">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="h-0.5 w-8 bg-brand"></div>
                            <h3 class="text-lg font-bold text-gray-900">All Categories</h3>
                        </div>
                        <div class="space-y-3">
                            @foreach($categories as $cat)
                                <a href="{{ route('category.show', $cat) }}" class="group block px-4 py-3 rounded-lg transition border-l-4 border-gray-200 hover:border-blue-300 hover:bg-gray-50 text-gray-700 hover:text-brand-text">
                                    <h4 class="font-semibold text-sm transition">{{ $cat->name }}</h4>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="flex-1">
                @if($products->count() > 0)
                    <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1 duration-300 border border-gray-100">
                                <!-- Product Image -->
                                <div class="bg-gradient-to-br from-gray-100 to-gray-200 h-48 w-full flex items-center justify-center relative overflow-hidden group">
                                    @if($product->images && count($product->images) > 0)
                                        <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-24 h-24 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Details -->
                                <div class="p-6">
                                    @if($product->category)
                                        <p class="text-xs font-semibold text-brand-text uppercase tracking-widest mb-3">{{ $product->category->name }}</p>
                                    @endif

                                    <h3 class="text-sm font-bold text-gray-900 mb-3 line-clamp-2 h-10">{{ $product->name }}</h3>

                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @if($product->code)
                                            <span class="inline-block px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded font-medium">{{ $product->code }}</span>
                                        @endif
                                        @if($product->size)
                                            <span class="inline-block px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded font-medium">{{ $product->size }}</span>
                                        @endif
                                    </div>

                                    @if($product->description)
                                        <p class="text-xs text-gray-500 mb-4 line-clamp-2 h-8 leading-relaxed">{{ $product->description }}</p>
                                    @endif

                                    <!-- Quantity and Add to Cart -->
                                    @auth
                                        <form action="{{ route('cart.add', $product) }}" method="POST" class="pt-4 border-t border-gray-200">
                                            @csrf
                                            <div class="flex gap-2">
                                                <input type="number" name="quantity" value="1" min="1" max="999" class="flex-1 px-3 py-2 border border-gray-300 rounded text-center text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none hover:border-gray-400 transition">
                                                <button type="submit" class="flex-1 px-3 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded text-sm font-semibold shadow-md transition hover:shadow-lg active:scale-95">
                                                    Add
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <div class="pt-4 border-t border-gray-200">
                                            <a href="{{ route('login') }}" class="block w-full text-center px-3 py-2 bg-brand hover:bg-brand-dark text-gray-900 rounded text-sm font-semibold shadow-md transition hover:shadow-lg active:scale-95">
                                                Login
                                            </a>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-16 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl border border-gray-200">
                        <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <p class="text-gray-700 text-lg font-semibold">No products found</p>
                        <p class="text-gray-500 text-sm mt-2">Try searching with different keywords</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function setLayout(cols) {
            const grid = document.getElementById('productsGrid');
            if (!grid) return;

            const buttons = document.querySelectorAll('.layout-btn');

            // Reset all buttons
            buttons.forEach(btn => {
                btn.classList.remove('bg-brand', 'text-white');
                btn.classList.add('text-gray-600', 'hover:text-gray-700');
            });

            // Find and highlight the clicked button
            const clickedBtn = event.target.closest('button');
            if (clickedBtn) {
                clickedBtn.classList.add('bg-brand', 'text-white');
                clickedBtn.classList.remove('text-gray-600', 'hover:text-gray-700');
            }

            // Update grid classes
            grid.className = 'grid gap-6';
            if (cols === 1) {
                grid.classList.add('grid-cols-1');
            } else if (cols === 2) {
                grid.classList.add('grid-cols-1', 'sm:grid-cols-2');
            } else if (cols === 3) {
                grid.classList.add('grid-cols-1', 'sm:grid-cols-2', 'md:grid-cols-3');
            } else if (cols === 4) {
                grid.classList.add('grid-cols-1', 'sm:grid-cols-2', 'md:grid-cols-3', 'lg:grid-cols-4');
            }
        }
    </script>
@endsection
