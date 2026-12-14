@extends('layouts.app')

@section('title', 'Contact Us')
<style>
div#multiSelectDropdown {
    height: 251px;
}
</style>
@section('content')
<div class="bg-gradient-to-r from-brand to-brand-dark text-gray-900 py-16">


    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row md:items-center justify-between gap-4">

        <h1 class="text-3xl font-bold text-gray-900">Contact Us</h1>

        <ol class="flex items-center space-x-4 text-sm text-gray-700 pr-4">
            <li>
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
            </li>
            &nbsp;&nbsp;&nbsp;
            <li class="flex items-center text-blue-300">
                <span class="mx-2">/</span>
                &nbsp;&nbsp;&nbsp;
                <span class="text-gray-900 font-medium">Contact Us</span>
            </li>
        </ol>

    </div>

</div>
<!-- <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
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

           
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="John Doe" required>
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

           
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="john@example.com" required>
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

           
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full px-4 py-2 border {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="+91 98765 43210" required>
                @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            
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
                                class="product-checkbox w-4 h-4 rounded text-brand-text border-gray-300 focus:ring-blue-500"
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

            
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-2 border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                    placeholder="Tell us how we can help you..." required>{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Security Check <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-4">
                    <div
                        class="flex items-center gap-3 bg-gray-100 px-5 py-3 rounded-lg border border-gray-300 select-none">
                        <span class="text-lg font-bold text-gray-800">{{ session('captcha_num1') }}</span>
                        <span class="text-lg font-bold text-brand-text">+</span>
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

           
            <button type="submit"
                class="col-span-2 w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-3 rounded-lg transition text-lg">
                Send Message
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6">
            <a href="{{ route('home') }}" class="text-brand-text hover:text-gray-900 font-medium">Back to Home</a>
        </p>
    </div>
</div> -->

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto py-16 px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <div class="lg:col-span-5 bg-white p-8 rounded-2xl border border-gray-200 shadow-sm" style="display:none;">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Contact Information</h2>

                <div class="space-y-6">
                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Company Address</h4>
                        <p class="text-gray-700 leading-relaxed">No. C-29/F, Malad Industrial Unit Co-Op. Society, Kanch
                            Pada, Ramchandra Lane Extn. Malad (West), Mumbai - 400064, Maharashtra, India</p>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Office Hours</h4>
                        <p class="text-gray-700">Mon To Sat - 09.00 - 07.00</p>
                        <p class="text-gray-700">Sunday - Close</p>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">E-mail</h4>
                        <a href="mailto:sharadjaswani@yahoo.in"
                            class="text-brand-text hover:text-gray-900 underline">sharadjaswani@yahoo.in</a>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Phone Numbers</h4>
                        <p class="text-gray-700">022-28440707 / 41210707</p>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Mobile Numbers</h4>
                        <p class="text-gray-700">+91-9819715788 / 9167695511</p>
                    </div>
                </div>
            </div>

            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl font-bold text-gray-900">Contact Information</h2>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 py-16">

                        <div
                            class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">

                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">
                                Company
                                Address & Office Hours</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">No. C-29/F, Malad Industrial Unit Co-Op.
                                Society, Kanch
                                Pada, Ramchandra Lane Extn. Malad (West), Mumbai - 400064, Maharashtra, India</p>
                            <p class="text-gray-700">Mon To Sat - 09.00 - 07.00</p>
                            <p class="text-gray-700">Sunday - Close</p>
                        </div>

                        <div
                            class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">

                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">
                                E-mail</h3>


                            <a href="mailto:sharadjaswani@yahoo.in"
                                class="text-brand-text hover:text-gray-900 underline">sharadjaswani@yahoo.in</a>
                        </div>

                        <div
                            class="group p-8 rounded-2xl border border-gray-100 bg-gray-50 hover:border-blue-500 hover:shadow-xl transition-all duration-300">

                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-text transition-colors">
                                Phone
                                Numbers & Mobile Numbers</h3>
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Phone Numbers
                                </h4>
                                <p class="text-gray-700">022-28440707 / 41210707</p>
                            </div>

                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Mobile
                                    Numbers</h4>
                                <p class="text-gray-700">+91-9819715788 / 9167695511</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <div class="lg:col-span-7 bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                <div class="text-center mb-8">
                    <img src="/logo.jpeg" alt="Plast India Logo" class="h-16 w-auto mx-auto mb-4">
                    <h2 class="text-3xl font-bold text-gray-900">Contact Us</h2>
                    <p class="text-gray-500 text-sm mt-2">Have a question or need assistance? We'd love to hear from
                        you.</p>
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


                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            placeholder="John Doe" required>
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>


                    <div class="col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            placeholder="john@example.com" required>
                        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>


                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-2 border {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            placeholder="+91 98765 43210" required>
                        @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>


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
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="multiSelectDropdown"
                                class="hidden absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-52 overflow-y-auto">
                                @foreach($products as $product)
                                <label
                                    class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 cursor-pointer text-sm text-gray-700">
                                    <input type="checkbox" value="{{ $product->id }}"
                                        class="product-checkbox w-4 h-4 rounded text-brand-text border-gray-300 focus:ring-blue-500"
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


                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-2 border {{ $errors->has('description') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none"
                            placeholder="Tell us how we can help you..." required>{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>



                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Security Check <span class="text-red-500">*</span>
                        </label>

                        <div class="flex flex-wrap items-center gap-3">
                            <div
                                class="flex items-center gap-2 bg-gray-100 px-4 py-3 rounded-lg border border-gray-300 select-none text-sm md:text-base">
                                <span class="font-bold text-gray-800">{{ session('captcha_num1') }}</span>
                                <span class="font-bold text-brand-text">+</span>
                                <span class="font-bold text-gray-800">{{ session('captcha_num2') }}</span>
                                <span class="font-bold text-gray-800">=</span>
                                <span class="font-bold text-gray-400">?</span>
                            </div>

                            <input type="number" name="captcha" placeholder="Answer"
                                class="flex-1 sm:flex-none sm:w-32 px-4 py-3 border {{ $errors->has('captcha') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition text-center font-bold"
                                required>
                        </div>
                        @error('captcha') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>


                    <button type="submit"
                        class="col-span-2 w-full bg-brand hover:bg-brand-dark text-gray-900 font-medium py-3 rounded-lg transition text-lg">
                        Send Message
                    </button>
                </form>

                <p class="text-center text-gray-600 mt-6">
                    <a href="{{ route('home') }}" class="text-brand-text hover:text-gray-900 font-medium">Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</div>


<div class="mt-8 overflow-hidden rounded-3xl shadow-lg border border-gray-100">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.1300326705104!2d72.83697091453543!3d19.189522087022873!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b6ef5c8146c3%3A0x5ab4cf59789db9c8!2sPLAST%20INDIA%20PACKAGING%20(P)%20LTD.!5e0!3m2!1sen!2sin!4v1594825263220!5m2!1sen!2sin"
        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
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