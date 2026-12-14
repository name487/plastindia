@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full bg-white rounded-lg shadow-md p-8">

        <div class="text-center mb-8">
            <img src="/logo.jpeg" alt="Plast India Logo" class="h-16 w-auto mx-auto mb-4">
            <h2 class="text-3xl font-bold text-gray-900">Contact Us</h2>
            <p class="text-gray-500 text-sm mt-2">Have a question or need assistance? We'd love to hear from you.</p>
        </div>

        @if(session('success'))
        <div
            class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 mb-6 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST" class="grid grid-cols-2 gap-6">
            @csrf

            <!-- Name -->
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="John Doe" required>
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="john@example.com" required>
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Phone -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="+91 98765 43210" required>
                @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Products multi-select -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Products of Interest
                    <span class="text-gray-400 font-normal">(optional)</span>
                </label>

                {{-- Hidden select for form submission --}}
                <select name="products[]" id="productSelect" multiple class="hidden">
                    @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ in_array($product->id, old('products', [])) ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                    @endforeach
                </select>

                {{-- Dropdown trigger --}}
                <div class="relative" id="multiSelectWrapper">
                    <button type="button" id="multiSelectBtn"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-left text-sm focus:ring-2 focus:ring-blue-500 outline-none transition flex justify-between items-center bg-white">
                        <span id="multiSelectLabel" class="text-gray-400">Select products...</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="multiSelectDropdown"
                        class="hidden absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-52 overflow-y-auto">
                        @foreach($products as $product)
                        <label
                            class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">
                            <input type="checkbox" value="{{ $product->id }}"
                                class="product-checkbox w-4 h-4 rounded text-blue-600 border-gray-300 focus:ring-blue-500"
                                {{ in_array($product->id, old('products', [])) ? 'checked' : '' }}>
                            {{ $product->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Selected tags --}}
                <div id="selectedTags" class="flex flex-wrap gap-2 mt-2"></div>

                @error('products') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-2 border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                    placeholder="Tell us how we can help you..." required>{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- CAPTCHA -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Security Check <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-4">
                    <div
                        class="flex items-center gap-3 bg-gray-100 px-5 py-3 rounded-lg border border-gray-300 select-none">
                        <span class="text-lg font-bold text-gray-800">{{ session('captcha_num1') }}</span>
                        <span class="text-lg font-bold text-blue-600">+</span>
                        <span class="text-lg font-bold text-gray-800">{{ session('captcha_num2') }}</span>
                        <span class="text-lg font-bold text-gray-800">=</span>
                        <span class="text-lg font-bold text-gray-400">?</span>
                    </div>
                    <input type="number" name="captcha" placeholder="Answer"
                        class="w-32 px-4 py-3 border {{ $errors->has('captcha') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-center text-lg font-bold"
                        required>
                </div>
                @error('captcha') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Submit -->
            <button type="submit"
                class="col-span-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg transition text-lg">
                Send Message
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-medium">Back to Home</a>
        </p>
    </div>
</div>

<script>
(function() {
    const btn = document.getElementById('multiSelectBtn');
    const dropdown = document.getElementById('multiSelectDropdown');
    const label = document.getElementById('multiSelectLabel');
    const tags = document.getElementById('selectedTags');
    const hiddenSel = document.getElementById('productSelect');
    const checkboxes = document.querySelectorAll('.product-checkbox');

    function sync() {
        const checked = [...checkboxes].filter(c => c.checked);

        [...hiddenSel.options].forEach(o => {
            o.selected = checked.some(c => c.value === o.value);
        });

        if (checked.length === 0) {
            label.textContent = 'Select products...';
            label.className = 'text-gray-400 text-sm';
        } else {
            label.textContent = checked.length + ' product' + (checked.length > 1 ? 's' : '') + ' selected';
            label.className = 'text-gray-700 text-sm';
        }

        tags.innerHTML = '';
        checked.forEach(c => {
            const name = c.closest('label').textContent.trim();
            const tag = document.createElement('span');
            tag.className =
                'inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1 rounded-full border border-blue-100';
            tag.innerHTML =
                `${name} <button type="button" data-val="${c.value}" class="remove-tag font-bold hover:text-blue-900">&times;</button>`;
            tags.appendChild(tag);
        });

        tags.querySelectorAll('.remove-tag').forEach(rb => {
            rb.addEventListener('click', function() {
                const cb = [...checkboxes].find(c => c.value === this.dataset.val);
                if (cb) {
                    cb.checked = false;
                    sync();
                }
            });
        });
    }

    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', function(e) {
        if (!document.getElementById('multiSelectWrapper').contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    checkboxes.forEach(cb => cb.addEventListener('change', sync));
    sync();
})();
</script>
@endsection