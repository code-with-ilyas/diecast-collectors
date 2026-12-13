<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Products</h2>
                <p class="text-xs text-slate-500">Manage all diecast models</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Product
            </a>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
        ❌ {{ session('error') }}
    </div>
    @endif

    {{-- Filters --}}
    <div class="mb-4 rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
        <form method="GET" id="filterForm" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            {{-- Search --}}
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                    class="block w-full pl-9 pr-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            {{-- Category --}}
            <div>
                <div class="searchable-dropdown relative" data-type="category">
                    <input type="hidden" name="category" class="dropdown-hidden-input" value="{{ request('category') }}">
                    <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 text-left">
                        <span class="dropdown-label {{ request('category') ? 'text-white' : 'text-slate-400' }}">
                            @php
                                $selectedCategory = request('category') ? $categories->firstWhere('id', request('category')) : null;
                            @endphp
                            {{ $selectedCategory ? $selectedCategory->name : 'All Categories' }}
                        </span>
                        <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                        <div class="p-2 border-b border-white/10">
                            <div class="relative">
                                <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50" placeholder="Search category...">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                        <div class="dropdown-options max-h-60 overflow-y-auto">
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="" data-name="All Categories" data-search="all categories">
                                <div class="font-semibold text-slate-400">All Categories</div>
                            </div>
                            @foreach($categories as $cat)
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="{{ $cat->id }}" data-name="{{ $cat->name }}" data-search="{{ strtolower($cat->name) }}">
                                <div class="flex items-center justify-between">
                                    <div class="font-semibold text-white truncate">{{ $cat->name }}</div>
                                    <div class="text-[10px] text-cyan-400">{{ $cat->products_count ?? 0 }}</div>
                                </div>
                            </div>
                            @endforeach
                            <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">No categories found</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status --}}
            <div>
                <div class="searchable-dropdown relative" data-type="status">
                    <input type="hidden" name="status" class="dropdown-hidden-input" value="{{ request('status') }}">
                    <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 text-left">
                        <span class="dropdown-label {{ request('status') ? 'text-white' : 'text-slate-400' }}">
                            @php
                                $statusLabels = ['available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold'];
                            @endphp
                            {{ request('status') ? ($statusLabels[request('status')] ?? 'All Status') : 'All Status' }}
                        </span>
                        <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                        <div class="p-2 border-b border-white/10">
                            <div class="relative">
                                <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50" placeholder="Search status...">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                        <div class="dropdown-options max-h-60 overflow-y-auto">
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="" data-name="All Status" data-search="all status">
                                <div class="font-semibold text-slate-400">All Status</div>
                            </div>
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="available" data-name="Available" data-search="available">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                    <span class="font-semibold text-white">Available</span>
                                </div>
                            </div>
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="reserved" data-name="Reserved" data-search="reserved">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                                    <span class="font-semibold text-white">Reserved</span>
                                </div>
                            </div>
                            <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                data-id="sold" data-name="Sold" data-search="sold">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-red-400"></span>
                                    <span class="font-semibold text-white">Sold</span>
                                </div>
                            </div>
                            <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">No status found</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-600 transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category', 'status']))
                <a href="{{ route('admin.products.index') }}" class="rounded-lg bg-white/[0.06] px-3 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.1] transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Products Table --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-white/[0.06] bg-white/[0.02]">
                    <tr>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Product</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">SKU</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Category</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Price</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Stock</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-4 py-3 text-right text-[10px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($products as $product)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500/20 to-cyan-500/20 border border-violet-500/20 overflow-hidden flex-shrink-0">
                                    @if($product->primaryImage)
                                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <svg class="h-5 w-5 text-violet-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-white">{{ $product->name }}</div>
                                    @if($product->is_featured)
                                        <span class="text-[10px] text-violet-400 font-bold">★ Featured</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-400 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="px-4 py-3 text-slate-400">{{ $product->category->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-cyan-400">Rs {{ number_format($product->selling_price) }}</div>
                            @if($product->has_discount)
                                <div class="text-[10px] text-slate-500 line-through">Rs {{ number_format($product->selling_price) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="{{ $product->stock_quantity > 0 ? 'text-white' : 'text-red-400 font-bold' }}">{{ $product->stock_quantity }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($product->status === 'available')
                                <span class="inline-flex rounded-md bg-emerald-500/20 px-2 py-1 text-[10px] font-bold text-emerald-400 border border-emerald-500/30">AVAILABLE</span>
                            @elseif($product->status === 'sold')
                                <span class="inline-flex rounded-md bg-red-500/20 px-2 py-1 text-[10px] font-bold text-red-400 border border-red-500/30">SOLD</span>
                            @else
                                <span class="inline-flex rounded-md bg-amber-500/20 px-2 py-1 text-[10px] font-bold text-amber-400 border border-amber-500/30">RESERVED</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1">
                                {{-- 📷 Gallery Icon — sirf 2+ images wale products par --}}
                                @if($product->images_count > 1)
                                <a href="{{ route('admin.products.gallery', $product) }}" class="rounded-lg bg-cyan-500/10 p-1.5 text-cyan-400 hover:bg-cyan-500/20 transition" title="View Gallery ({{ $product->images_count }} images)">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </a>
                                @endif
                                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-violet-500/20 hover:text-violet-400 transition" title="Edit">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-red-500/20 hover:text-red-400 transition" title="Delete">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="h-12 w-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <div class="text-slate-400 font-semibold">
                                    @if(request()->hasAny(['search', 'category', 'status']))
                                        No products match your filters
                                    @else
                                        No products found
                                    @endif
                                </div>
                                @if(request()->hasAny(['search', 'category', 'status']))
                                    <a href="{{ route('admin.products.index') }}" class="text-sm text-violet-400 hover:text-violet-300">Clear filters</a>
                                @else
                                    <a href="{{ route('admin.products.create') }}" class="text-sm text-violet-400 hover:text-violet-300">Add your first product →</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="border-t border-white/[0.06] p-4">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    <script>
        document.querySelectorAll('.searchable-dropdown').forEach(function(dropdown) {
            const trigger = dropdown.querySelector('.dropdown-trigger');
            const menu = dropdown.querySelector('.dropdown-menu');
            const searchInput = dropdown.querySelector('.dropdown-search');
            const options = dropdown.querySelectorAll('.dropdown-option');
            const hiddenInput = dropdown.querySelector('.dropdown-hidden-input');
            const label = dropdown.querySelector('.dropdown-label');
            const noResults = dropdown.querySelector('.no-results');
            const arrow = trigger.querySelector('svg');

            if (!trigger) return;

            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
                document.querySelectorAll('.dropdown-trigger svg').forEach(s => s.style.transform = '');

                if (isHidden) {
                    menu.classList.remove('hidden');
                    arrow.style.transform = 'rotate(180deg)';
                    searchInput.focus();
                } else {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                }
            });

            if (searchInput) {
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
                    if (visibleCount === 0) noResults.classList.remove('hidden');
                    else noResults.classList.add('hidden');
                });
            }

            options.forEach(opt => {
                opt.addEventListener('click', function() {
                    hiddenInput.value = this.dataset.id;
                    label.textContent = this.dataset.name;
                    if (this.dataset.id === '') {
                        label.classList.add('text-slate-400');
                        label.classList.remove('text-white');
                    } else {
                        label.classList.add('text-white');
                        label.classList.remove('text-slate-400');
                    }
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                    document.getElementById('filterForm').submit();
                });
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    menu.classList.add('hidden');
                    arrow.style.transform = '';
                }
            });
        });
    </script>
</x-app-layout>