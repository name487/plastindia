@extends('layouts.admin')

@section('title', 'Create Product')
@section('page_title', 'Create Product')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Products
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8 max-w-3xl">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create New Product</h3>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-2 gap-6 mb-6">
                <!-- Product Name -->
                <div class="col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="Product name"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Product Code -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Product Code</label>
                    <input type="text"
                           id="code"
                           name="code"
                           value="{{ old('code') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('code') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="e.g., PS 3">
                    @error('code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Product Size -->
                <div>
                    <label for="size" class="block text-sm font-medium text-gray-700 mb-2">Size / Capacity</label>
                    <input type="text"
                           id="size"
                           name="size"
                           value="{{ old('size') }}"
                           class="w-full px-4 py-2 border {{ $errors->has('size') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="e.g., 65 ml">
                    @error('size')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Qty per Box -->
                <div>
                    <label for="qty_per_box" class="block text-sm font-medium text-gray-700 mb-2">Qty per Box</label>
                    <input type="number"
                           id="qty_per_box"
                           name="qty_per_box"
                           value="{{ old('qty_per_box') }}"
                           min="1"
                           class="w-full px-4 py-2 border {{ $errors->has('qty_per_box') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="e.g., 100">
                    @error('qty_per_box')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                    <select id="category_id"
                            name="category_id"
                            class="w-full px-4 py-2 border {{ $errors->has('category_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            required>
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (₹ per piece) *</label>
                    <input type="number"
                           id="price"
                           name="price"
                           value="{{ old('price') }}"
                           step="0.01"
                           min="0"
                           class="w-full px-4 py-2 border {{ $errors->has('price') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                           placeholder="0.00"
                           required>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="is_active"
                            name="is_active"
                            class="w-full px-4 py-2 border {{ $errors->has('is_active') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            required>
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Inactive products are hidden from the website.</p>
                    @error('is_active')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label for="color_id" class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                    <select id="color_id"
                            name="color_id"
                            class="w-full px-4 py-2 border {{ $errors->has('color_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
                        <option value="">No color</option>
                        @foreach ($colors as $color)
                            <option value="{{ $color->id }}" {{ (string) old('color_id') === (string) $color->id ? 'selected' : '' }}>
                                {{ $color->name }}{{ $color->is_active ? '' : ' (inactive)' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Manage the list on the <a href="{{ route('admin.colors.index') }}" class="text-blue-600 hover:underline" target="_blank">Colors</a> page.
                    </p>
                    @error('color_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="w-full px-4 py-2 border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                              placeholder="Product description...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Images -->
                <div class="col-span-2">
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-2">Product Images (Max 5)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition"
                         onclick="document.getElementById('images').click()">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="33" cy="20" r="5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M16 32l9.5-9.5 14.5 14.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
                    </div>
                    <input type="file"
                           id="images"
                           name="images[]"
                           multiple
                           accept="image/*"
                           class="hidden"
                           onchange="updateImagePreview()">
                    @error('images.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <!-- Image Preview -->
                    <div id="imagePreview" class="grid grid-cols-4 gap-4 mt-4"></div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                    Create Product
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        function updateImagePreview() {
            const preview = document.getElementById('imagePreview');
            const files = document.getElementById('images').files;
            preview.innerHTML = '';

            for (let i = 0; i < Math.min(files.length, 5); i++) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-24 object-cover rounded-lg border border-gray-300';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(files[i]);
            }
        }
    </script>
@endsection
