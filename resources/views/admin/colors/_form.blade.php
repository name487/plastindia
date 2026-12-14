{{-- Shared fields for create/edit. Expects optional $color. --}}
@php $color = $color ?? null; @endphp

<!-- Name Field -->
<div class="mb-6">
    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Color Name *</label>
    <input type="text"
           id="name"
           name="name"
           value="{{ old('name', $color?->name) }}"
           class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
           placeholder="e.g., Transparent, Red, Blue"
           required>
    @error('name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- Swatch Field -->
<div class="mb-6">
    <label for="hex_code" class="block text-sm font-medium text-gray-700 mb-2">Swatch Color</label>
    <div class="flex items-center gap-3">
        <input type="color"
               id="hex_picker"
               value="{{ old('hex_code', $color?->hex_code) ?: '#ffffff' }}"
               class="h-10 w-14 border border-gray-300 rounded-lg cursor-pointer">
        <input type="text"
               id="hex_code"
               name="hex_code"
               value="{{ old('hex_code', $color?->hex_code) }}"
               maxlength="7"
               class="w-40 px-4 py-2 border {{ $errors->has('hex_code') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
               placeholder="#FF0000">
    </div>
    <p class="text-xs text-gray-500 mt-1">Optional. Leave empty for colors like "Transparent" or "Multicolor".</p>
    @error('hex_code')
        <p class="text-red-500 text-sm mt-1">Enter a hex code like #FF0000.</p>
    @enderror
</div>

<!-- Status Field -->
<div class="mb-6">
    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
    <select id="is_active"
            name="is_active"
            class="w-full px-4 py-2 border {{ $errors->has('is_active') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
            required>
        <option value="1" {{ (string) old('is_active', $color ? (int) $color->is_active : '1') === '1' ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (string) old('is_active', $color ? (int) $color->is_active : '1') === '0' ? 'selected' : '' }}>Inactive</option>
    </select>
    <p class="text-xs text-gray-500 mt-1">Inactive colors are not offered in the product Color dropdown.</p>
    @error('is_active')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<script>
    (function () {
        const picker = document.getElementById('hex_picker');
        const text = document.getElementById('hex_code');
        picker.addEventListener('input', () => { text.value = picker.value.toUpperCase(); });
        text.addEventListener('input', () => {
            if (/^#[0-9A-Fa-f]{6}$/.test(text.value)) picker.value = text.value;
        });
    })();
</script>
