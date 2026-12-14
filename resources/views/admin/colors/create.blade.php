@extends('layouts.admin')

@section('title', 'Create Color')
@section('page_title', 'Create Color')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.colors.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Colors
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create New Color</h3>

        <form action="{{ route('admin.colors.store') }}" method="POST">
            @csrf

            @include('admin.colors._form')

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                    Create Color
                </button>
                <a href="{{ route('admin.colors.index') }}"
                   class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
