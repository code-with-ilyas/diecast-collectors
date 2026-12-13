<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Create New Offer</h2>
            <p class="text-xs text-slate-500">Set title, dates & add products</p>
        </div>
    </x-slot>

    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
        <div class="text-sm font-bold text-red-400 mb-2">Please fix:</div>
        <ul class="text-xs text-red-300 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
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

    <form method="POST" action="{{ route('admin.offers.store') }}" id="offerForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">

                {{-- Offer Details --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                        Offer Details
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title *</label>
                            <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., Eid Sale 2026"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                            <textarea name="description" rows="2" placeholder="Short description for homepage..."
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Badge Text</label>
                                <input type="text" name="badge_text" value="{{ old('badge_text') }}" placeholder="e.g., Limited Time" maxlength="50"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Accent Color</label>
                                <select name="accent_color" class="dark-select block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                                    <option value="violet" @selected(old('accent_color', 'violet') === 'violet')>Violet</option>
                                    <option value="cyan" @selected(old('accent_color') === 'cyan')>Cyan</option>
                                    <option value="emerald" @selected(old('accent_color') === 'emerald')>Emerald</option>
                                    <option value="amber" @selected(old('accent_color') === 'amber')>Amber</option>
                                    <option value="red" @selected(old('accent_color') === 'red')>Red</option>
                                </select>
                            </div>
                        </div>

                        {{-- DATE ONLY --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Starts On <span class="text-slate-600 normal-case font-normal">(khali = abhi live)</span></label>
                                <input type="date" name="starts_at" value="{{ old('starts_at') }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 [color-scheme:dark]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Ends On <span class="text-slate-600 normal-case font-normal">(khali = kabhi nahi)</span></label>
                                <input type="date" name="ends_at" value="{{ old('ends_at') }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 [color-scheme:dark]">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div class="flex flex-col gap-2 pt-6">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))
                                        class="rounded bg-white/[0.03] border-white/10 text-violet-500 focus:ring-violet-500">
                                    <span class="text-sm text-slate-300">Active</span>
                                </label>
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))
                                        class="rounded bg-white/[0.03] border-white/10 text-violet-500 focus:ring-violet-500">
                                    <span class="text-sm text-slate-300">Feature on homepage</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Products --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                        Products in Offer
                    </h3>

                    <div id="itemsContainer" class="space-y-3"></div>

                    <button type="button" id="addProductBtn"
                        class="mt-3 inline-flex items-center gap-2 rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/20 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Product
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-white mb-2">💡 Tips</h3>
                    <ul class="text-xs text-slate-500 space-y-2">
                        <li>• Product dropdown mein <span class="text-cyan-400 font-semibold">type karein</span> — search ho jayega</li>
                        <li>• <span class="text-cyan-400 font-semibold">Offer Price</span> manually type karein</li>
                        <li>• <span class="text-slate-400 font-semibold">Original Price</span> read-only reference</li>
                        <li>• Multiple products add kar sakte hain</li>
                        <li>• Sold mark hone par auto hide ho jayega</li>
                    </ul>

                    <button type="submit"
                        class="mt-6 w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        Create Offer
                    </button>
                    <a href="{{ route('admin.offers.index') }}"
                        class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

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
        window.offerProducts = @json($productsJson);
    </script>

    <script>
        (function () {
            'use strict';
            const products = window.offerProducts || [];
            let itemCount = 0;

            function addItem() {
                const container = document.getElementById('itemsContainer');
                if (!container) return;

                const index = itemCount++;
                const div = document.createElement('div');
                div.className = 'item-row rounded-xl border border-white/10 bg-white/[0.03] p-4';

                // Build options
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
                                '<input type="hidden" class="product-id-input" name="items[' + index + '][product_id]" required>' +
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
                            '<input type="number" name="items[' + index + '][offer_price]" step="0.01" min="0" required placeholder="Type..." ' +
                                'class="offer-price block w-full px-3 py-2 text-sm bg-cyan-500/[0.06] border border-cyan-500/30 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/60 focus:ring-1 focus:ring-cyan-500/30 font-bold">' +
                        '</div>' +
                        '<div class="col-span-12 sm:col-span-1 flex justify-end">' +
                            '<button type="button" class="remove-item rounded-lg bg-red-500/10 p-2 text-red-400 hover:bg-red-500/20 transition" title="Remove">' +
                                '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="mt-2 text-[10px] text-slate-500 product-hint"></div>';

                container.appendChild(div);

                // ===== Searchable dropdown behavior =====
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
                const hint = div.querySelector('.product-hint');
                const removeBtn = div.querySelector('.remove-item');

                // Toggle dropdown
                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isHidden = menu.classList.contains('hidden');

                    // Close other dropdowns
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

                // Search filter
                searchInput.addEventListener('input', function() {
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

                // Select option
                options.forEach(opt => {
                    opt.addEventListener('click', function() {
                        hiddenInput.value = this.dataset.id;
                        label.textContent = this.dataset.name;
                        label.classList.remove('text-slate-400');
                        label.classList.add('text-white');

                        const price = parseFloat(this.dataset.price);
                        const stock = this.dataset.stock;

                        originalDisplay.textContent = 'Rs ' + price.toLocaleString();

                        priceInput.value = price;
                        priceInput.focus();
                        priceInput.select();

                        hint.innerHTML = 'Original: <span class="text-slate-400">Rs ' + price.toLocaleString() + '</span> · Stock: <span class="text-cyan-400">' + stock + '</span> · <span class="text-cyan-400">Edit offer price above</span>';

                        menu.classList.add('hidden');
                        arrow.style.transform = '';
                    });
                });

                // Prevent menu close when typing in search
                searchInput.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
                menu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });

                // Close on outside click
                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target)) {
                        menu.classList.add('hidden');
                        arrow.style.transform = '';
                    }
                });

                // Remove row
                removeBtn.addEventListener('click', function() {
                    div.remove();
                });
            }

            window.addItem = addItem;

            const btn = document.getElementById('addProductBtn');
            if (btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    addItem();
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                if (document.getElementById('itemsContainer').children.length === 0) {
                    addItem();
                }
            });
        })();
    </script>
</x-app-layout>