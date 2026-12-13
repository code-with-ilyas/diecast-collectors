x<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Edit Purchase #{{ str_pad($purchase->id, 4, '0', STR_PAD_LEFT) }}</h2>
            <p class="text-xs text-slate-500">Stock touch nahi hoga — sirf record update hoga</p>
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

    <form method="POST" action="{{ route('admin.purchases.update', $purchase) }}" id="purchaseForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">

                {{-- Supplier Info --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                        Supplier Information
                    </h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Supplier Name</label>
                                <input type="text" name="supplier_name" value="{{ old('supplier_name', $purchase->supplier_name) }}"
                                    placeholder="Hot Wheels Pakistan"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Phone</label>
                                <input type="text" name="supplier_phone" value="{{ old('supplier_phone', $purchase->supplier_phone) }}"
                                    placeholder="0300-1234567"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Purchase Date *</label>
                            <input type="date" name="purchase_date" value="{{ old('purchase_date', $purchase->purchase_date->format('Y-m-d')) }}" required
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                        </div>
                    </div>
                </div>

                {{-- Products --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                        Products Purchased
                    </h3>

                    <div id="itemsContainer" class="space-y-3">
                        @foreach($purchase->items as $index => $item)
                        <div class="item-row rounded-xl border border-white/10 bg-white/[0.03] p-4">
                            <div class="grid grid-cols-12 gap-2 items-end">
                                <div class="col-span-12 sm:col-span-5">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Product</label>
                                    <select name="items[{{ $index }}][product_id]" class="product-select block w-full px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50" required>
                                        <option value="" class="bg-[#0f0d14] text-slate-400">— Select Product —</option>
                                        @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            data-cost="{{ $product->cost_price }}"
                                            data-stock="{{ $product->stock_quantity }}"
                                            class="bg-[#0f0d14] text-white"
                                            {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Qty</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ old('items.'.$index.'.quantity', $item->quantity) }}" min="1" required
                                        class="qty-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                                </div>
                                <div class="col-span-4 sm:col-span-2">
                                    <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Cost/Unit</label>
                                    <input type="number" name="items[{{ $index }}][cost_price]" value="{{ old('items.'.$index.'.cost_price', $item->cost_price) }}" step="0.01" min="0" required
                                        class="cost-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                                </div>
                                <div class="col-span-4 sm:col-span-3 flex items-center justify-between">
                                    <div class="text-right">
                                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total</div>
                                        <div class="subtotal text-base font-bold text-cyan-400">Rs {{ number_format($item->total) }}</div>
                                    </div>
                                    @if($loop->index > 0)
                                    <button type="button" onclick="this.closest('.item-row').remove(); calculateTotals();" class="ml-2 rounded-lg bg-red-500/10 p-1.5 text-red-400 hover:bg-red-500/20 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="addItem()" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/20 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Another Product
                    </button>
                </div>

                {{-- Notes --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="2" placeholder="Supplier details, bulk discount..."
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('notes', $purchase->notes) }}</textarea>
                </div>
            </div>

            {{-- Summary --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-white mb-4">Purchase Summary</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-400">
                            <span>Total Items</span>
                            <span id="summary-items" class="font-bold text-white">{{ $purchase->total_items }}</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Total Amount</span>
                            <span id="summary-total" class="font-bold text-cyan-400 text-lg">Rs {{ number_format($purchase->total_amount) }}</span>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-lg border border-amber-500/30 bg-amber-500/10 text-xs text-amber-300">
                        ⚠️ Stock touch nahi hoga. Sirf record update hoga.
                    </div>

                    <button type="submit" class="mt-4 w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        Update Purchase
                    </button>
                    <a href="{{ route('admin.purchases.index') }}" class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

    <script>
        let itemCount = {{ $purchase->items->count() }};

        function addItem() {
            const container = document.getElementById('itemsContainer');
            const div = document.createElement('div');
            div.className = 'item-row rounded-xl border border-white/10 bg-white/[0.03] p-4';
            div.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-end">
                    <div class="col-span-12 sm:col-span-5">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Product</label>
                        <select name="items[${itemCount}][product_id]" class="product-select block w-full px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50" required>
                            <option value="" class="bg-[#0f0d14] text-slate-400">— Select Product —</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                data-cost="{{ $product->cost_price }}"
                                data-stock="{{ $product->stock_quantity }}"
                                class="bg-[#0f0d14] text-white">
                                {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-4 sm:col-span-2">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Qty</label>
                        <input type="number" name="items[${itemCount}][quantity]" value="1" min="1" required
                            class="qty-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                    </div>
                    <div class="col-span-4 sm:col-span-2">
                        <label class="block text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Cost/Unit</label>
                        <input type="number" name="items[${itemCount}][cost_price]" value="" step="0.01" min="0" required
                            class="cost-input block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                    </div>
                    <div class="col-span-4 sm:col-span-3 flex items-center justify-between">
                        <div class="text-right">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total</div>
                            <div class="subtotal text-base font-bold text-cyan-400">Rs 0</div>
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
            const select = row.querySelector('.product-select');
            const qty = row.querySelector('.qty-input');
            const cost = row.querySelector('.cost-input');

            if (select) {
                select.addEventListener('change', function() {
                    const option = this.options[this.selectedIndex];
                    if (option.dataset.cost) {
                        cost.value = option.dataset.cost;
                    }
                    calculateTotals();
                });
            }

            if (qty) qty.addEventListener('input', calculateTotals);
            if (cost) cost.addEventListener('input', calculateTotals);
        }

        function calculateTotals() {
            let totalAmount = 0;
            let totalItems = 0;

            document.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('.product-select');
                const qty = parseInt(row.querySelector('.qty-input')?.value || 0);
                const cost = parseFloat(row.querySelector('.cost-input')?.value || 0);

                if (select && select.selectedIndex > 0) {
                    const subtotal = qty * cost;
                    totalAmount += subtotal;
                    totalItems += qty;

                    row.querySelector('.subtotal').textContent = 'Rs ' + subtotal.toLocaleString();
                } else {
                    row.querySelector('.subtotal').textContent = 'Rs 0';
                }
            });

            document.getElementById('summary-total').textContent = 'Rs ' + totalAmount.toLocaleString();
            document.getElementById('summary-items').textContent = totalItems;
        }

        document.querySelectorAll('.item-row').forEach(attachEvents);
    </script>
</x-app-layout>