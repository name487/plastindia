@extends('layouts.app')

@section('title', $currentCategory ? $currentCategory->name : 'Products')

@section('content')

    <!-- Header Banner with Gradient Background -->
    <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-blue-700" style="padding-top: 50px; padding-bottom: 50px;">
        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-64 h-64 md:w-96 md:h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-x-1/2"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 md:w-96 md:h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 translate-x-1/2"></div>

        <!-- Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            @if($currentCategory)
                <p style="color: rgba(255, 255, 255, 0.8);" class="text-xs md:text-base font-semibold uppercase tracking-widest mb-2 md:mb-4">Category</p>
                <h1 style="color: white;" class="text-3xl md:text-7xl font-bold mb-3 md:mb-6 tracking-tight">{{ $currentCategory->name }}</h1>
                <p style="color: rgba(255, 255, 255, 0.9);" class="text-sm md:text-2xl font-medium">Explore our premium collection of {{ strtolower($currentCategory->name) }} products</p>
            @else
                <h1 style="color: white;" class="text-3xl md:text-7xl font-bold mb-3 md:mb-6 tracking-tight">All Products</h1>
                <p style="color: rgba(255, 255, 255, 0.9);" class="text-sm md:text-2xl font-medium">Discover our wide range of premium products</p>
            @endif
        </div>
    </div>

    <!-- Search & Layout Section -->
    <div class="bg-gray-50" style="padding-top: 10px; padding-bottom: 15px;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <!-- Layout Switcher Left Side - Hidden on Mobile -->
                <div class="hidden md:flex gap-2 border border-gray-300 rounded-lg p-2 bg-gray-50">
                    <button onclick="setLayout(1)" class="layout-btn px-3 py-2 rounded text-sm font-semibold bg-blue-600 text-white transition hover:bg-blue-700" data-layout="1" title="List View - 1 per row">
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

                <!-- Search Box -->
                <form action="{{ route('products.search') }}" method="GET" class="flex gap-2 w-full md:w-auto order-first md:order-last">
                    <input
                        type="text"
                        name="q"
                        placeholder="Search products..."
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 flex-1 md:w-48"
                        value="{{ request('q', '') }}"
                    >
                    @if($currentCategory)
                        <input type="hidden" name="category" value="{{ $currentCategory->id }}">
                    @endif
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition md:px-6 md:py-2">
                        Search
                    </button>
                </form>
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
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('text-gray-600', 'hover:text-gray-700');
            });

            // Find and highlight the clicked button
            const clickedBtn = event.target.closest('button');
            if (clickedBtn) {
                clickedBtn.classList.add('bg-blue-600', 'text-white');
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

    <!-- Products Section with Categories Sidebar -->
    <div id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top: 10px; padding-bottom: 42px;">
        <div class="flex gap-6">
            <!-- Categories Sidebar -->
            @if($categories->count() > 0)
                <div class="hidden lg:block w-72 flex-shrink-0">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 sticky top-24">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="h-0.5 w-8 bg-blue-600"></div>
                            <h3 class="text-lg font-bold text-gray-900">All Categories</h3>
                        </div>
                        <div class="space-y-3">
                            @foreach($categories as $cat)
                                <a href="/?category={{ $cat->id }}" class="group block px-4 py-3 rounded-lg transition {{ $currentCategory && $cat->id === $currentCategory->id ? 'bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-600 text-blue-700' : 'hover:bg-gray-50 border-l-4 border-gray-200 hover:border-blue-300 text-gray-700 hover:text-blue-600' }}">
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
                    <div id="productsGrid" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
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
                                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-widest mb-3">{{ $product->category->name }}</p>
                                    @endif

                                    <h3 class="text-sm font-bold text-gray-900 mb-3 min-h-10">{{ $product->name }}</h3>

                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @if($product->code)
                                            <span class="inline-block px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded font-medium">{{ $product->code }}</span>
                                        @endif
                                        @if($product->size)
                                            <span class="inline-block px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded font-medium">{{ $product->size }}</span>
                                        @endif
                                        @if($product->color)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 text-gray-600 text-xs rounded font-medium">
                                                <span class="w-3 h-3 rounded-full border border-gray-300" style="background-color: {{ $product->color->hex_code ?? 'transparent' }};"></span>
                                                {{ $product->color->name }}
                                            </span>
                                        @endif
                                        @if($product->qty_per_box)
                                            <span class="inline-block px-2.5 py-1 bg-green-100 text-green-700 text-xs rounded font-medium">{{ $product->qty_per_box }} Pcs/Box</span>
                                        @endif
                                    </div>

                                    @if($product->description)
                                        <p class="text-xs text-gray-500 mb-4 line-clamp-2 h-8 leading-relaxed">{{ $product->description }}</p>
                                    @endif

                                    <!-- Quantity and Add to Cart -->
                                    <form class="addToCartForm pt-4 border-t border-gray-200" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}">
                                        @csrf
                                        <div class="flex gap-2">
                                            @php
                                                $qtyInCart = $cartItems->get($product->id)?->quantity ?? 1;
                                            @endphp
                                            <input type="number" name="quantity" value="{{ $qtyInCart }}" min="1" max="999" autocomplete="off" class="flex-1 px-3 py-2 border border-gray-300 rounded text-center text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none hover:border-gray-400 transition">
                                            <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-semibold shadow-md transition hover:shadow-lg active:scale-95 addToCartBtn">
                                                Add
                                            </button>
                                        </div>
                                    </form>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m0 0L4 7m8 4v10l8-4v-10L12 11z"></path>
                        </svg>
                        <p class="text-gray-700 text-lg font-semibold">{{ $currentCategory ? 'No products in this category yet' : 'No products available yet' }}</p>
                        <p class="text-gray-500 text-sm mt-2">Check back soon for amazing deals!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Clean up old saved quantities from previous versions
        document.addEventListener('DOMContentLoaded', function() {
            Object.keys(localStorage)
                .filter(key => key.startsWith('product_qty_'))
                .forEach(key => localStorage.removeItem(key));
        });

        // Reload when restored from back/forward cache so quantities reflect the current cart
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                window.location.reload();
            }
        });

        // Handle AJAX add to cart
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('addToCartForm')) {
                e.preventDefault();

                const form = e.target;
                const productId = form.dataset.productId;
                const productName = form.dataset.productName;
                const quantity = form.querySelector('input[name="quantity"]').value;
                const button = form.querySelector('.addToCartBtn');
                const originalText = button.textContent;

                console.log('Adding to cart:', { productId, productName, quantity });

                // Disable button and show loading state
                button.disabled = true;
                button.textContent = 'Adding...';
                button.classList.add('opacity-50');

                // Get CSRF token
                const csrfToken = form.querySelector('input[name="_token"]').value;

                // Send AJAX request
                const url = '{{ route("cart.add", ":productId") }}'.replace(':productId', productId);
                console.log('Fetching URL:', url);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        quantity: quantity
                    })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        // Show success message
                        showSuccessAlert(data.message || productName + ' added to cart!');

                        // Update cart count dynamically (no page reload)
                        setTimeout(() => {
                            updateCartCount();
                        }, 300);
                    } else {
                        // Show error message
                        showErrorAlert(data.message || 'Failed to add product to cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showErrorAlert('Failed to add product to cart');
                })
                .finally(() => {
                    // Re-enable button
                    button.disabled = false;
                    button.textContent = originalText;
                    button.classList.remove('opacity-50');
                });
            }
        });

        // Function to show success alert
        function showSuccessAlert(message) {
            const alertsDiv = document.getElementById('alerts');
            const successDiv = document.createElement('div');
            successDiv.className = 'bg-green-50 border border-green-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in';
            successDiv.innerHTML = `
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-green-800">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-600 hover:text-green-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            `;
            alertsDiv.appendChild(successDiv);

            // Auto-remove after 3 seconds
            setTimeout(() => {
                successDiv.style.animation = 'slide-out 0.3s ease-in forwards';
                setTimeout(() => successDiv.remove(), 300);
            }, 3000);
        }

        // Function to show error alert
        function showErrorAlert(message) {
            const alertsDiv = document.getElementById('alerts');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'bg-red-50 border border-red-200 rounded-lg p-4 shadow-lg max-w-sm animate-slide-in';
            errorDiv.innerHTML = `
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-red-800">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800 flex-shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            `;
            alertsDiv.appendChild(errorDiv);
        }

        // Function to update cart count
        function updateCartCount() {
            console.log('updateCartCount called');
            fetch('{{ route("cart.count") }}')
                .then(response => {
                    console.log('Cart count response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Cart count data:', data);

                    const badge = document.getElementById('cartCount');
                    console.log('Badge element:', badge);
                    if (badge) {
                        badge.textContent = data.count;
                        if (data.count > 0) {
                            badge.style.display = 'flex';
                            badge.classList.remove('hidden');
                        } else {
                            badge.style.display = 'none';
                            badge.classList.add('hidden');
                        }
                        console.log('Updated cart badge to:', data.count);
                    } else {
                        console.log('Badge element not found!');
                    }
                })
                .catch(error => console.error('Error updating cart count:', error));
        }
    </script>
@endsection
