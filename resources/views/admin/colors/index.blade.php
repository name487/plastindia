@extends('layouts.admin')

@section('title', 'Colors')
@section('page_title', 'Colors')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-2xl font-bold text-gray-900">Manage Colors</h3>
        <a href="{{ route('admin.colors.create') }}"
           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
            + Add Color
        </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Colors Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if ($colors->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Color</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Hex Code</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Products</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($colors as $color)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm text-gray-900 font-medium">
                                <span class="inline-flex items-center gap-3">
                                    <span class="w-5 h-5 rounded-full border border-gray-300 flex-shrink-0"
                                          style="background-color: {{ $color->hex_code ?? 'transparent' }};"></span>
                                    {{ $color->name }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $color->hex_code ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $color->products_count }}</td>
                            <td class="px-6 py-3 text-sm">
                                @if ($color->is_active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded font-medium">Active</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded font-medium">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.colors.edit', $color) }}"
                                       class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-sm font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.colors.destroy', $color) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Delete this color?{{ $color->products_count ? ' ' . $color->products_count . ' product(s) will have no color.' : '' }}');">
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
                {{ $colors->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center text-gray-500">
                <p class="mb-4">No colors found.</p>
                <a href="{{ route('admin.colors.create') }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                    Create First Color
                </a>
            </div>
        @endif
    </div>
@endsection
