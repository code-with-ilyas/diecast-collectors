<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Record New Sale</h2>
            <p class="text-xs text-slate-500">Stock automatically reduce hoga</p>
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

    <form method="POST" action="{{ route('admin.sales.store') }}" id="saleForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Customer Info + Items --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Customer Info --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                        Customer Information
                    </h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Customer Name *</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Phone</label>
                                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                                    placeholder="0300-1234567"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Address (Optional)</label>
                            <textarea name="customer_address" rows="2"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('customer_address') }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sale Date *</label>
                                <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Discount (Rs)</label>
                                <input type="number" name="discount" value="{{ old('discount', 0) }}" min="0" step="0.01"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Products --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                        Products
                    </h3>

                    <div id="itemsContainer" class="space-y-3">
                        {{-- First item --}}
                        <div class="item-row rounded-xl border border-white/10 bg-white/[0.03] p-4">
                            <div class="grid grid-cols-12 gap-2 items-end">
                                <div class="col-span-12 sm:col-span-5">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Product</label>

                                    {{-- Custom Searchable Dropdown --}}
                                    <div class="searchable-dropdown relative" data-index="0">
                                        {{-- Hidden input to store selected product --}}
                                        <input type="hidden" name="items[0][product_id]" class="product-id-input" required>

                                        {{-- Trigger Button --}}
                                        <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50 text-left">
                                            <span class="dropdown-label text-slate-400">— Select Product —</span>
                                            <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </button>

                                        {{-- Dropdown Menu --}}
                                        <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                                            {{-- Search Input --}}
                                            <div class="p-2 border-b border-white/10">
                                                <div class="relative">
                                                    <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50" placeholder="Search product...">
                                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                </div>
                                            </div>

                                            {{-- Options List --}}
                                            <div class="dropdown-options max-h-60 overflow-y-auto">
                                                @foreach($products as $product)
                                                <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03] {{ $product->stock_quantity <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                    data-search="{{ strtolower($product->name) }} {{ strtolower($product->sku ?? '') }}"
                                                    data-price="{{ $product->selling_price }}"
                                                    data-cost="{{ $product->cost_price }}"
                                                    data-stock="{{ $product->stock_quantity }}"
                                                    data-disabled="{{ $product->stock_quantity <= 0 ? 'true' : 'false' }}">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex-1 min-w-0">
                                                            <div class="font-semibold text-white truncate">{{ $product->name }}</div>
                                                            <div class="text-[10px] text-slate-500">{{ $product->sku }}</div>
                                                        </div>
                                                        <div class="ml-2 text-right">
                                                            <div class="text-xs font-bold {{ $product->stock_quantity <= 0 ? 'text-red-400' : 'text-emerald-400' }}">
                                                                Stock: {{ $product->stock_quantity }}
                                                            </div>
                                                            @if($product->stock_quantity <= 0)
                                                            <div class="text-[9px] text-red-400">OUT OF STOCK</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                                <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">
                                                    No products found
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Qty</label>
                                    <input type="number" name="items[0][quantity]" value="1" min="1" required
                                        class="qty-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                                </div>
                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Price</label>
                                    <input type="number" name="items[0][selling_price]" value="" step="0.01" min="0" required
                                        class="price-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                                </div>
                                <div class="col-span-4 sm:col-span-3 text-right">
                                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Subtotal</div>
                                    <div class="subtotal text-base font-bold text-cyan-400">Rs 0</div>
                                    <div class="cost-info text-[10px] text-slate-500">Cost: —</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" onclick="addItem()" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/20 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Another Product
                    </button>
                </div>

                {{-- Notes --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="2" placeholder="Delivery details, special instructions..."
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Right: Summary --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-white mb-4">Sale Summary</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-400">
                            <span>Total Amount</span>
                            <span id="summary-total" class="font-bold text-white">Rs 0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Total Cost</span>
                            <span id="summary-cost" class="font-bold text-slate-500">Rs 0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Total Profit</span>
                            <span id="summary-profit" class="font-bold text-emerald-400">Rs 0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Discount</span>
                            <span id="summary-discount" class="font-bold text-red-400">Rs 0</span>
                        </div>
                        <div class="border-t border-white/10 pt-3 flex justify-between">
                            <span class="font-bold text-white">Net Profit</span>
                            <span id="summary-netprofit" class="font-bold text-emerald-400 text-lg">Rs 0</span>
                        </div>
                    </div>

                    <button type="submit" class="mt-6 w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        Confirm Sale
                    </button>
                    <a href="{{ route('admin.sales.index') }}" class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

    <script>
        let itemCount = 1;
        let openDropdown = null;

        function addItem() {
            const container = document.getElementById('itemsContainer');
            const div = document.createElement('div');
            div.className = 'item-row rounded-xl border border-white/10 bg-white/[0.03] p-4';
            div.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-end">
                    <div class="col-span-12 sm:col-span-5">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Product</label>

                        <div class="searchable-dropdown relative" data-index="${itemCount}">
                            <input type="hidden" name="items[${itemCount}][product_id]" class="product-id-input" required>

                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50 text-left">
                                <span class="dropdown-label text-slate-400">— Select Product —</span>
                                <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                                <div class="p-2 border-b border-white/10">
                                    <div class="relative">
                                        <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50" placeholder="Search product...">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>

                                <div class="dropdown-options max-h-60 overflow-y-auto">
                                    @foreach($products as $product)
                                    <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03] ${'{{ $product->stock_quantity <= 0 ? "opacity-50 cursor-not-allowed" : "" }}'}"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-search="{{ strtolower($product->name) }} {{ strtolower($product->sku ?? '') }}"
                                        data-price="{{ $product->selling_price }}"
                                        data-cost="{{ $product->cost_price }}"
                                        data-stock="{{ $product->stock_quantity }}"
                                        data-disabled="{{ $product->stock_quantity <= 0 ? 'true' : 'false' }}">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-semibold text-white truncate">{{ $product->name }}</div>
                                                <div class="text-[10px] text-slate-500">{{ $product->sku }}</div>
                                            </div>
                                            <div class="ml-2 text-right">
                                                <div class="text-xs font-bold {{ $product->stock_quantity <= 0 ? 'text-red-400' : 'text-emerald-400' }}">
                                                    Stock: {{ $product->stock_quantity }}
                                                </div>
                                                @if($product->stock_quantity <= 0)
                                                <div class="text-[9px] text-red-400">OUT OF STOCK</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">
                                        No products found
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-4 sm:col-span-2">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Qty</label>
                        <input type="number" name="items[${itemCount}][quantity]" value="1" min="1" required
                            class="qty-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                    </div>
                    <div class="col-span-4 sm:col-span-2">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Price</label>
                        <input type="number" name="items[${itemCount}][selling_price]" value="" step="0.01" min="0" required
                            class="price-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                    </div>
                    <div class="col-span-4 sm:col-span-3 flex items-center justify-between">
                        <div class="text-right">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Subtotal</div>
                            <div class="subtotal text-base font-bold text-cyan-400">Rs 0</div>
                            <div class="cost-info text-[10px] text-slate-500">Cost: —</div>
                        </div>
                        <button type="button" onclick="this.closest('.item-row').remove(); calculateTotals();" class="ml-2 rounded-lg bg-red-500/10 p-1.5 text-red-400 hover:bg-red-500/20 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachEvents(div);
            itemCount++;
        }

        function attachEvents(row) {
            const dropdown = row.querySelector('.searchable-dropdown');
            if (!dropdown) return;

            const trigger = dropdown.querySelector('.dropdown-trigger');
            const menu = dropdown.querySelector('.dropdown-menu');
            const searchInput = dropdown.querySelector('.dropdown-search');
            const options = dropdown.querySelectorAll('.dropdown-option');
            const hiddenInput = dropdown.querySelector('.product-id-input');
            const label = dropdown.querySelector('.dropdown-label');
            const noResults = dropdown.querySelector('.no-results');
            const arrow = trigger.querySelector('svg');

            const qty = row.querySelector('.qty-input');
            const price = row.querySelector('.price-input');

            // Toggle dropdown
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');

                // Close any other open dropdown
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
                document.querySelectorAll('.dropdown-trigger svg').forEach(s => s.style.transform = '');

                if (isHidden) {
                    menu.classList.remove('hidden');
                    arrow.style.transform = 'rotate(180deg)';
                    searchInput.focus();
                    openDropdown = dropdown;
                } else {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                    openDropdown = null;
                }
            });

            // Search filter
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();
                let visibleCount = 0;

                options.forEach(opt => {
                    const searchData = opt.dataset.search || '';
                    if (term === '' || searchData.includes(term)) {
                        opt.style.display = '';
                        visibleCount++;
                    } else {
                        opt.style.display = 'none';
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
                    if (this.dataset.disabled === 'true') {
                        alert('❌ "' + this.dataset.name + '" ka stock 0 hai. Select nahi ho sakta.');
                        return;
                    }

                    hiddenInput.value = this.dataset.id;
                    label.textContent = this.dataset.name;
                    label.classList.remove('text-slate-400');
                    label.classList.add('text-white');

                    if (price) {
                        price.value = this.dataset.price;
                    }

                    if (qty) {
                        qty.max = this.dataset.stock || 1;
                    }

                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                    openDropdown = null;

                    calculateTotals();
                });
            });

            // Close on outside click
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                }
            });

            // Close on Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                }
            });

            // Qty validation
            if (qty) {
                qty.addEventListener('input', function() {
                    if (hiddenInput.value) {
                        const selectedOption = Array.from(options).find(o => o.dataset.id === hiddenInput.value);
                        if (selectedOption) {
                            const maxStock = parseInt(selectedOption.dataset.stock || 0);
                            const currentQty = parseInt(this.value || 0);

                            if (currentQty > maxStock) {
                                this.value = maxStock;
                                alert('⚠️ Maximum ' + maxStock + ' units bech sakte hain. Stock: ' + maxStock);
                            }
                        }
                    }
                    calculateTotals();
                });
            }

            if (price) price.addEventListener('input', calculateTotals);
        }

        function calculateTotals() {
            let totalAmount = 0;
            let totalCost = 0;

            document.querySelectorAll('.item-row').forEach(row => {
                const hiddenInput = row.querySelector('.product-id-input');
                const qty = parseInt(row.querySelector('.qty-input')?.value || 0);
                const price = parseFloat(row.querySelector('.price-input')?.value || 0);
                const dropdown = row.querySelector('.searchable-dropdown');

                if (hiddenInput && hiddenInput.value && dropdown) {
                    const selectedOption = Array.from(dropdown.querySelectorAll('.dropdown-option')).find(o => o.dataset.id === hiddenInput.value);
                    const cost = selectedOption ? parseFloat(selectedOption.dataset.cost || 0) : 0;
                    const subtotal = qty * price;
                    const itemCost = qty * cost;

                    totalAmount += subtotal;
                    totalCost += itemCost;

                    row.querySelector('.subtotal').textContent = 'Rs ' + subtotal.toLocaleString();
                    row.querySelector('.cost-info').textContent = 'Cost: Rs ' + cost.toLocaleString();
                } else {
                    row.querySelector('.subtotal').textContent = 'Rs 0';
                    row.querySelector('.cost-info').textContent = 'Cost: —';
                }
            });

            const discount = parseFloat(document.querySelector('input[name="discount"]')?.value || 0);
            const totalProfit = totalAmount - totalCost;
            const netProfit = totalProfit - discount;

            document.getElementById('summary-total').textContent = 'Rs ' + totalAmount.toLocaleString();
            document.getElementById('summary-cost').textContent = 'Rs ' + totalCost.toLocaleString();
            document.getElementById('summary-profit').textContent = 'Rs ' + totalProfit.toLocaleString();
            document.getElementById('summary-discount').textContent = 'Rs ' + discount.toLocaleString();
            document.getElementById('summary-netprofit').textContent = 'Rs ' + netProfit.toLocaleString();
        }

        // Initialize first row
        document.querySelectorAll('.item-row').forEach(attachEvents);
        document.querySelector('input[name="discount"]')?.addEventListener('input', calculateTotals);
    </script>
</x-app-layout>