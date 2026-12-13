<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Edit: {{ $offer->title }}</h2>
                <p class="text-xs text-slate-500">Manage offer details & items</p>
            </div>
            <a href="{{ route('admin.offers.index') }}" class="text-sm text-slate-400 hover:text-white transition">← Back</a>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">{{ $errors->first() }}</div>
    @endif

    <style>
        .dark-select {
            color-scheme: dark;
            background-color: #0f0d14;
            color: #ffffff;
        }
        .dark-select option {
            background-color: #0f0d14 !important;
            color: #ffffff !important;
            padding: 8px 12px;
        }
        .dark-select option:checked,
        .dark-select option:hover {
            background-color: #1a1820 !important;
            color: #22d3ee !important;
        }
        .searchable-dropdown .dropdown-option.is-hidden {
            display: none;
        }
        .searchable-dropdown .dropdown-option:hover {
            background: rgba(34, 211, 238, 0.08);
        }
    </style>

    {{-- Update Offer Info --}}
    <form method="POST" action="{{ route('admin.offers.update', $offer) }}" class="mb-6">
        @csrf @method('PUT')

        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Offer Details</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $offer->title) }}" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                    <textarea name="description" rows="2"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">{{ old('description', $offer->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Badge Text</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $offer->badge_text) }}" maxlength="50"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Accent Color</label>
                    <select name="accent_color" class="dark-select block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                        @foreach(['violet', 'cyan', 'emerald', 'amber', 'red'] as $color)
                        <option value="{{ $color }}" @selected(old('accent_color', $offer->accent_color) === $color)>{{ ucfirst($color) }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- DATE ONLY --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Starts On <span class="text-slate-600 normal-case font-normal">(khali = abhi live)</span></label>
                    <input type="date" name="starts_at" value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d')) }}"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 [color-scheme:dark]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Ends On <span class="text-slate-600 normal-case font-normal">(khali = kabhi nahi)</span></label>
                    <input type="date" name="ends_at" value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d')) }}"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 [color-scheme:dark]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $offer->sort_order) }}" min="0"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                </div>
                <div class="flex flex-col gap-2 pt-6">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offer->is_active))
                            class="rounded bg-white/[0.03] border-white/10 text-violet-500 focus:ring-violet-500">
                        <span class="text-sm text-slate-300">Active</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $offer->is_featured))
                            class="rounded bg-white/[0.03] border-white/10 text-violet-500 focus:ring-violet-500">
                        <span class="text-sm text-slate-300">Feature on homepage</span>
                    </label>
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    Update Details
                </button>
            </div>
        </div>
    </form>

    {{-- Items List (Read-only — sold status managed by Sale form) --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-white">Items in Offer ({{ $offer->items->count() }})</h3>
            <span class="text-[10px] text-slate-500 italic">Sold status auto-managed via Sales form</span>
        </div>

        <div class="space-y-3">
            @forelse($offer->items as $item)
            <div class="rounded-xl border {{ $item->is_sold ? 'border-red-500/20 bg-red-500/5' : 'border-white/10 bg-white/[0.03]' }} p-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <div class="h-14 w-14 rounded-lg bg-white/[0.04] flex items-center justify-center overflow-hidden flex-shrink-0">
                        @if($item->product?->primaryImage)
                        <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" class="h-full w-full object-cover">
                        @else
                        <svg class="h-6 w-6 text-slate-600" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-white text-sm truncate">{{ $item->product?->name ?? 'Product Deleted' }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $item->product?->sku }} · Original: Rs {{ number_format($item->original_price) }}
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="text-sm font-bold text-cyan-400">Rs {{ number_format($item->offer_price) }}</div>
                        <div class="text-[10px] text-red-400 font-bold">-{{ $item->discount_percentage }}%</div>
                    </div>

                    @if($item->is_sold)
                    <span class="rounded-md bg-red-500/20 px-2 py-1 text-[10px] font-bold text-red-400">
                        ✓ SOLD {{ $item->sold_at?->diffForHumans() }}
                    </span>
                    @else
                    <span class="rounded-md bg-emerald-500/20 px-2 py-1 text-[10px] font-bold text-emerald-400">
                        AVAILABLE
                    </span>
                    <form method="POST" action="{{ route('admin.offers.items.destroy', $item) }}" onsubmit="return confirm('Remove item from offer?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-500/10 p-1.5 text-red-400 hover:bg-red-500/20 transition" title="Remove">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-500">No items yet. Add below.</p>
            @endforelse
        </div>
    </div>

    {{-- Add New Items --}}
    <form method="POST" action="{{ route('admin.offers.update', $offer) }}">
        @csrf @method('PUT')
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Add More Products</h3>

            <div id="newItemsContainer" class="space-y-3"></div>

            <button type="button" id="addNewItemBtn"
                class="mt-3 inline-flex items-center gap-2 rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/20 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Product
            </button>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    Save New Items
                </button>
            </div>
        </div>
    </form>

    {{-- Products JSON --}}
    @php
        $productsJson = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'price' => (float) $p->selling_price,
                'stock' => (int) $p->stock_quantity,
            ];
        })->values()->toArray();
    @endphp

    <script>
        window.offerEditProducts = @json($productsJson);
    </script>

    <script>
        (function () {
            'use strict';
            const products = window.offerEditProducts || [];
            let newItemCount = 0;

            function addNewItem() {
                const container = document.getElementById('newItemsContainer');
                if (!container) return;

                const index = newItemCount++;
                const div = document.createElement('div');
                div.className = 'new-item-row rounded-xl border border-white/10 bg-white/[0.03] p-4';

                let optionsHtml = '';
                for (let i = 0; i < products.length; i++) {
                    const p = products[i];
                    const searchText = (p.name + ' ' + p.sku).toLowerCase();
                    optionsHtml += '<div class="dropdown-option px-3 py-2 text-sm cursor-pointer border-b border-white/[0.04] hover:bg-white/[0.06] transition" ' +
                        'data-id="' + p.id + '" ' +
                        'data-name="' + p.name + '" ' +
                        'data-search="' + searchText + '" ' +
                        'data-price="' + p.price + '" ' +
                        'data-stock="' + p.stock + '">' +
                        '<div class="flex items-center justify-between gap-2">' +
                            '<div class="flex-1 min-w-0">' +
                                '<div class="font-semibold text-white truncate">' + p.name + '</div>' +
                                '<div class="text-[10px] text-slate-500">' + p.sku + '</div>' +
                            '</div>' +
                            '<div class="text-right flex-shrink-0">' +
                                '<div class="text-[11px] font-bold text-cyan-400">Rs ' + p.price + '</div>' +
                                '<div class="text-[9px] ' + (p.stock > 0 ? 'text-emerald-400' : 'text-red-400') + '">Stock: ' + p.stock + '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
                }

                div.innerHTML =
                    '<div class="grid grid-cols-12 gap-3 items-end">' +
                        '<div class="col-span-12 sm:col-span-5">' +
                            '<label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Product</label>' +
                            '<div class="searchable-dropdown relative">' +
                                '<input type="hidden" class="product-id-input" name="new_items[' + index + '][product_id]">' +
                                '<button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50 text-left cursor-pointer">' +
                                    '<span class="dropdown-label text-slate-400 truncate">— Select Product —</span>' +
                                    '<svg class="h-4 w-4 text-slate-500 transition-transform flex-shrink-0 dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>' +
                                    '</svg>' +
                                '</button>' +
                                '<div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">' +
                                    '<div class="p-2 border-b border-white/10">' +
                                        '<div class="relative">' +
                                            '<input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50" placeholder="Search by name or SKU...">' +
                                            '<svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                                                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>' +
                                            '</svg>' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="dropdown-options max-h-64 overflow-y-auto">' +
                                        optionsHtml +
                                        '<div class="no-results hidden px-3 py-6 text-sm text-center text-slate-500">No products found</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                        '<div class="col-span-6 sm:col-span-3">' +
                            '<label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Original Price</label>' +
                            '<div class="original-display flex items-center h-[38px] px-3 text-sm bg-white/[0.02] border border-white/10 rounded-lg text-slate-400 font-semibold">—</div>' +
                        '</div>' +
                        '<div class="col-span-6 sm:col-span-3">' +
                            '<label class="block text-[10px] uppercase tracking-wider text-cyan-400 font-bold mb-1">Offer Price *</label>' +
                            '<input type="number" name="new_items[' + index + '][offer_price]" step="0.01" min="0" placeholder="Type..." ' +
                                'class="offer-price block w-full px-3 py-2 text-sm bg-cyan-500/[0.06] border border-cyan-500/30 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/60 focus:ring-1 focus:ring-cyan-500/30 font-bold">' +
                        '</div>' +
                        '<div class="col-span-12 sm:col-span-1 flex justify-end">' +
                            '<button type="button" class="remove-item rounded-lg bg-red-500/10 p-2 text-red-400 hover:bg-red-500/20 transition" title="Remove">' +
                                '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                            '</button>' +
                        '</div>' +
                    '</div>';

                container.appendChild(div);

                const dropdown = div.querySelector('.searchable-dropdown');
                const trigger = div.querySelector('.dropdown-trigger');
                const menu = div.querySelector('.dropdown-menu');
                const searchInput = div.querySelector('.dropdown-search');
                const options = div.querySelectorAll('.dropdown-option');
                const hiddenInput = div.querySelector('.product-id-input');
                const label = div.querySelector('.dropdown-label');
                const noResults = div.querySelector('.no-results');
                const arrow = div.querySelector('.dropdown-arrow');
                const priceInput = div.querySelector('.offer-price');
                const originalDisplay = div.querySelector('.original-display');
                const removeBtn = div.querySelector('.remove-item');

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isHidden = menu.classList.contains('hidden');

                    document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
                    document.querySelectorAll('.dropdown-arrow').forEach(s => s.style.transform = '');

                    if (isHidden) {
                        menu.classList.remove('hidden');
                        arrow.style.transform = 'rotate(180deg)';
                        searchInput.value = '';
                        options.forEach(opt => opt.classList.remove('is-hidden'));
                        noResults.classList.add('hidden');
                        setTimeout(() => searchInput.focus(), 50);
                    } else {
                        menu.classList.add('hidden');
                        arrow.style.transform = '';
                    }
                });

                searchInput.addEventListener('input', function () {
                    const term = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    options.forEach(opt => {
                        const searchData = opt.dataset.search || '';
                        if (term === '' || searchData.includes(term)) {
                            opt.classList.remove('is-hidden');
                            visibleCount++;
                        } else {
                            opt.classList.add('is-hidden');
                        }
                    });

                    if (visibleCount === 0) {
                        noResults.classList.remove('hidden');
                    } else {
                        noResults.classList.add('hidden');
                    }
                });

                options.forEach(opt => {
                    opt.addEventListener('click', function () {
                        hiddenInput.value = this.dataset.id;
                        label.textContent = this.dataset.name;
                        label.classList.remove('text-slate-400');
                        label.classList.add('text-white');

                        const price = parseFloat(this.dataset.price);
                        originalDisplay.textContent = 'Rs ' + price.toLocaleString();

                        priceInput.value = price;
                        priceInput.focus();
                        priceInput.select();

                        menu.classList.add('hidden');
                        arrow.style.transform = '';
                    });
                });

                searchInput.addEventListener('click', function (e) { e.stopPropagation(); });
                menu.addEventListener('click', function (e) { e.stopPropagation(); });

                document.addEventListener('click', function (e) {
                    if (!dropdown.contains(e.target)) {
                        menu.classList.add('hidden');
                        arrow.style.transform = '';
                    }
                });

                removeBtn.addEventListener('click', function () {
                    div.remove();
                });
            }

            const btn = document.getElementById('addNewItemBtn');
            if (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    addNewItem();
                });
            }

            window.addNewItem = addNewItem;
        })();
    </script>
</x-app-layout>