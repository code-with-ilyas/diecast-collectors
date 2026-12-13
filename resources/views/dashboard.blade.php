<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Dashboard</h2>
            <p class="text-xs text-slate-500">Welcome back, {{ Auth::user()->name }}!</p>
        </div>
    </x-slot>

    {{-- Welcome Banner --}}
    <div class="mb-6 rounded-2xl border border-white/[0.08] bg-gradient-to-br from-violet-600/15 via-[#0f0d14] to-cyan-500/15 p-6 sm:p-8 overflow-hidden relative">
        <div class="absolute -top-20 -right-20 h-40 w-40 rounded-full bg-violet-500/20 blur-[60px]"></div>
        <div class="absolute -bottom-20 -left-20 h-40 w-40 rounded-full bg-cyan-500/20 blur-[60px]"></div>
        <div class="relative">
            <div class="inline-flex items-center gap-2 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.15em] text-cyan-300 mb-3">
                <span class="relative flex h-1.5 w-1.5">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75 animate-ping"></span>
                    <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                </span>
                Admin Panel
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">Welcome Back, {{ Auth::user()->name }} 👋</h1>
            <p class="mt-2 text-sm text-slate-400 max-w-xl">
                Aaj {{ $stats['today_sales_count'] }} sales — Rs {{ number_format($stats['today_sales_amount']) }} revenue.
                Today's purchases: Rs {{ number_format($stats['today_purchases_amount']) }}.
            </p>
        </div>
    </div>

    {{-- ===== TOP STAT CARDS (6 cards) ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        {{-- Products --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-violet-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-500/15 text-violet-400 border border-violet-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="text-xl font-black text-white">{{ number_format($stats['total_products']) }}</div>
            <div class="text-[10px] text-slate-500 mt-1">
                <span class="text-emerald-400 font-semibold">{{ $stats['available_products'] }}</span> available ·
                <span class="text-red-400 font-semibold">{{ $stats['sold_products'] }}</span> sold
            </div>
        </div>

        {{-- Sales --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-cyan-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-500/15 text-cyan-400 border border-cyan-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="text-xl font-black text-cyan-400">Rs {{ number_format($stats['total_sales_amount']) }}</div>
            <div class="text-[10px] text-slate-500 mt-1">{{ $stats['total_sales_count'] }} records</div>
        </div>

        {{-- Purchases --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-orange-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-500/15 text-orange-400 border border-orange-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="text-xl font-black text-orange-400">Rs {{ number_format($stats['total_purchases_amount']) }}</div>
            <div class="text-[10px] text-slate-500 mt-1">{{ $stats['total_purchases_count'] }} records · {{ $stats['total_purchases_items'] }} items</div>
        </div>

        {{-- Net Income --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-emerald-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-xl font-black {{ $stats['net_income'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                Rs {{ number_format($stats['net_income']) }}
            </div>
            <div class="text-[10px] text-slate-500 mt-1">Sales − Purchases</div>
        </div>

        {{-- Profit --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-green-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-500/15 text-green-400 border border-green-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <div class="text-xl font-black text-green-400">Rs {{ number_format($stats['total_profit']) }}</div>
            <div class="text-[10px] text-slate-500 mt-1">Net profit</div>
        </div>

        {{-- Offers --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-4 hover:border-amber-500/40 transition-all">
            <div class="flex items-center justify-between mb-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400 border border-amber-500/20">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
            </div>
            <div class="text-xl font-black text-amber-400">{{ $stats['live_offers'] }} / {{ $stats['total_offers'] }}</div>
            <div class="text-[10px] text-slate-500 mt-1">{{ $stats['offer_items_sold'] }} of {{ $stats['offer_items_total'] }} items sold</div>
        </div>
    </div>

    {{-- ===== SALES vs PURCHASES — LAST 7 DAYS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <div class="lg:col-span-2 rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-white">Sales vs Purchases — Last 7 Days</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daily revenue and cost comparison</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="mb-4">
                <h3 class="text-base font-bold text-white">Categories</h3>
                <p class="text-xs text-slate-500 mt-0.5">Products by category</p>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ===== MONTHLY SALES vs PURCHASES ===== --}}
    <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-white">Sales vs Purchases — Last 6 Months</h3>
                <p class="text-xs text-slate-500 mt-0.5">Monthly revenue and cost overview</p>
            </div>
        </div>
        <div class="h-56">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    {{-- ===== RECENT SALES + RECENT PURCHASES ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        {{-- Recent Sales --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Recent Sales</h3>
                <a href="{{ route('admin.sales.index') }}" class="text-xs text-cyan-400 hover:text-cyan-300 transition">View All →</a>
            </div>
            <div class="space-y-2">
                @forelse($recentSales as $sale)
                <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3 hover:border-cyan-500/30 transition">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-500/15 text-cyan-400 flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ $sale->customer_name }}</div>
                        <div class="text-[11px] text-slate-500">{{ $sale->sale_date->format('d M Y') }}</div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="text-sm font-bold text-cyan-400">Rs {{ number_format($sale->total_amount) }}</div>
                        <div class="text-[10px] text-emerald-400">+Rs {{ number_format($sale->net_profit) }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-sm">
                    No sales yet. <a href="{{ route('admin.sales.create') }}" class="text-cyan-400 hover:underline">Record first →</a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Purchases --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Recent Purchases</h3>
                <a href="{{ route('admin.purchases.index') }}" class="text-xs text-orange-400 hover:text-orange-300 transition">View All →</a>
            </div>
            <div class="space-y-2">
                @forelse($recentPurchases as $purchase)
                <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3 hover:border-orange-500/30 transition">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-500/15 text-orange-400 flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ $purchase->supplier_name ?? 'No Supplier' }}</div>
                        <div class="text-[11px] text-slate-500">{{ $purchase->purchase_date->format('d M Y') }} · {{ $purchase->total_items }} items</div>
                    </div>
                    <div class="text-sm font-bold text-orange-400 flex-shrink-0">Rs {{ number_format($purchase->total_amount) }}</div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-sm">
                    No purchases yet. <a href="{{ route('admin.purchases.create') }}" class="text-orange-400 hover:underline">Add first →</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ===== LOW STOCK + TOP PRODUCTS + RECENT OFFERS ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Low Stock --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Low Stock Alert</h3>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-amber-400 hover:text-amber-300 transition">View All →</a>
            </div>
            <div class="space-y-2">
                @forelse($lowStockProducts as $product)
                <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-2.5 hover:border-amber-500/30 transition">
                    <div class="h-9 w-9 rounded-lg bg-white/[0.04] flex items-center justify-center overflow-hidden flex-shrink-0">
                        @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" class="h-full w-full object-cover">
                        @else
                        <svg class="h-4 w-4 text-slate-600" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $product->name }}</div>
                        <div class="text-[10px] text-slate-500">{{ $product->sku }}</div>
                    </div>
                    <span class="rounded-md bg-amber-500/20 px-1.5 py-0.5 text-[10px] font-bold text-amber-400 flex-shrink-0">
                        {{ $product->stock_quantity }}
                    </span>
                </div>
                @empty
                <div class="text-center py-6 text-slate-500 text-xs">✅ All well-stocked!</div>
                @endforelse
            </div>
        </div>

        {{-- Top Products --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Top 5 Sellers</h3>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider">All time</span>
            </div>
            <div class="space-y-2">
                @forelse($topProducts as $index => $item)
                <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-2.5">
                    <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-cyan-500 text-white text-xs font-bold flex-shrink-0">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $item->product?->name ?? 'Deleted' }}</div>
                        <div class="text-[10px] text-slate-500">{{ $item->total_sold }} units</div>
                    </div>
                    <div class="text-xs font-bold text-emerald-400 flex-shrink-0">Rs {{ number_format($item->revenue) }}</div>
                </div>
                @empty
                <div class="text-center py-6 text-slate-500 text-xs">No sales data yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Offers --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">Recent Offers</h3>
                <a href="{{ route('admin.offers.index') }}" class="text-xs text-amber-400 hover:text-amber-300 transition">View All →</a>
            </div>
            <div class="space-y-2">
                @forelse($recentOffers as $offer)
                <a href="{{ route('admin.offers.edit', $offer) }}" class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-2.5 hover:border-amber-500/30 transition">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-{{ $offer->accent_color }}-500/15 text-{{ $offer->accent_color }}-400 flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $offer->title }}</div>
                        <div class="text-[10px] text-slate-500">{{ $offer->available_count }}/{{ $offer->items_count }} items</div>
                    </div>
                    <span class="rounded-md bg-{{ $offer->status_color }}-500/20 px-1.5 py-0.5 text-[9px] font-bold text-{{ $offer->status_color }}-400 flex-shrink-0 uppercase">
                        {{ $offer->status_label }}
                    </span>
                </a>
                @empty
                <div class="text-center py-6 text-slate-500 text-xs">
                    No offers. <a href="{{ route('admin.offers.create') }}" class="text-amber-400 hover:underline">Create →</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // ===== Sales vs Purchases (7 Days) =====
        (function() {
            const ctx = document.getElementById('salesChart');
            if (!ctx) return;

            const salesData = @json($salesChart);
            const purchasesData = @json($purchasesChart);
            const labels = salesData.map(d => d.label);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Sales',
                            data: salesData.map(d => d.amount),
                            borderColor: '#22d3ee',
                            backgroundColor: 'rgba(34, 211, 238, 0.1)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#22d3ee',
                            pointBorderColor: '#0f0d14',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                        },
                        {
                            label: 'Purchases',
                            data: purchasesData.map(d => d.amount),
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.1)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#f97316',
                            pointBorderColor: '#0f0d14',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: { color: '#94a3b8', font: { size: 11 }, usePointStyle: true, pointStyle: 'circle' }
                        },
                        tooltip: {
                            backgroundColor: '#0f0d14',
                            borderColor: '#22d3ee',
                            borderWidth: 1,
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 12,
                            callbacks: {
                                label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString()
                            }
                        }
                    },
                    scales: {
                        x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.04)' },
                            ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => 'Rs ' + v.toLocaleString() }
                        }
                    }
                }
            });
        })();

        // ===== Monthly Sales vs Purchases =====
        (function() {
            const ctx = document.getElementById('monthlyChart');
            if (!ctx) return;

            const data = @json($monthlyChart);
            const labels = data.map(d => d.label);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Sales',
                            data: data.map(d => d.sales),
                            backgroundColor: 'rgba(34, 211, 238, 0.7)',
                            borderColor: '#22d3ee',
                            borderWidth: 2,
                            borderRadius: 6,
                        },
                        {
                            label: 'Purchases',
                            data: data.map(d => d.purchases),
                            backgroundColor: 'rgba(249, 115, 22, 0.7)',
                            borderColor: '#f97316',
                            borderWidth: 2,
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: { color: '#94a3b8', font: { size: 11 }, usePointStyle: true, pointStyle: 'circle' }
                        },
                        tooltip: {
                            backgroundColor: '#0f0d14',
                            borderColor: '#8b5cf6',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString()
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.04)' },
                            ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => 'Rs ' + v.toLocaleString() }
                        }
                    }
                }
            });
        })();

        // ===== Category Doughnut =====
        (function() {
            const ctx = document.getElementById('categoryChart');
            if (!ctx) return;

            const chartData = @json($categoryChart);
            const colors = ['#8b5cf6', '#22d3ee', '#10b981', '#f59e0b', '#ef4444', '#ec4899'];

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartData.map(d => d.label),
                    datasets: [{
                        data: chartData.map(d => d.count),
                        backgroundColor: colors.slice(0, chartData.length),
                        borderColor: '#0f0d14',
                        borderWidth: 3,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#94a3b8', font: { size: 11 }, padding: 10,
                                usePointStyle: true, pointStyle: 'circle',
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f0d14',
                            borderColor: '#8b5cf6',
                            borderWidth: 1,
                            padding: 12,
                        }
                    }
                }
            });
        })();
    </script>
</x-app-layout>