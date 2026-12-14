@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Products')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-2xl font-bold text-gray-900">Manage Products</h3>
        <a href="{{ route('admin.products.create') }}"
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
            + Add Product
        </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Products Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if ($products->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Product</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Code</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Size</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Category</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Price</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Images</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm font-medium text-gray-900">
                                {{ Str::limit($product->name, 30) }}
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $product->code ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $product->size ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </td>
                            <td class="px-6 py-3 text-sm font-medium text-gray-900">₹{{ number_format($product->price, 2) }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">
                                @if ($product->images && count($product->images) > 0)
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded">{{ count($product->images) }} images</span>
                                @else
                                    <span class="text-gray-400">No images</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-sm">
                                @if ($product->is_active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded font-medium">Active</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded font-medium">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-sm font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm font-medium">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center text-gray-500">
                <p class="mb-4">No products found.</p>
                <a href="{{ route('admin.products.create') }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                    Create First Product
                </a>
            </div>
        @endif
    </div>
@endsection
