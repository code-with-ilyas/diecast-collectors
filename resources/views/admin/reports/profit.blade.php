<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Profit Reports</h2>
                <p class="text-xs text-slate-500">Detailed profit & revenue analysis</p>
            </div>
            <div class="text-right">
                <div class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">Period</div>
                <div class="text-xs text-white font-bold">{{ $fromDate->format('d M Y') }} → {{ $toDate->format('d M Y') }}</div>
            </div>
        </div>
    </x-slot>

    <style>
        .dark-date {
            color-scheme: dark;
        }
    </style>

    {{-- Date Filter --}}
    <form method="GET" class="mb-6 rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">From Date</label>
            <input type="date" name="from_date" value="{{ request('from_date', $fromDate->format('Y-m-d')) }}"
                class="dark-date px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">To Date</label>
            <input type="date" name="to_date" value="{{ request('to_date', $toDate->format('Y-m-d')) }}"
                class="dark-date px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
        </div>
        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-gradient-to-r from-violet-600 to-cyan-500 rounded-lg hover:from-violet-500 hover:to-cyan-400 transition">
            Apply
        </button>
        <a href="{{ route('admin.reports.profit') }}" class="px-4 py-2 text-sm font-bold text-slate-400 bg-white/[0.04] border border-white/10 rounded-lg hover:bg-white/[0.08] transition">
            Reset
        </a>
    </form>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl border border-cyan-500/20 bg-gradient-to-b from-cyan-500/[0.06] to-white/[0.01] p-5">
            <div class="text-[10px] uppercase tracking-wider text-cyan-400 font-bold mb-1">Total Sales</div>
            <div class="text-2xl font-black text-cyan-400">Rs {{ number_format($stats['total_sales']) }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $stats['sales_count'] }} records · avg Rs {{ number_format($stats['avg_sale']) }}</div>
        </div>

        <div class="rounded-2xl border border-orange-500/20 bg-gradient-to-b from-orange-500/[0.06] to-white/[0.01] p-5">
            <div class="text-[10px] uppercase tracking-wider text-orange-400 font-bold mb-1">Total Purchases</div>
            <div class="text-2xl font-black text-orange-400">Rs {{ number_format($stats['total_purchases']) }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $stats['purchases_count'] }} records</div>
        </div>

        <div class="rounded-2xl border border-emerald-500/20 bg-gradient-to-b from-emerald-500/[0.06] to-white/[0.01] p-5">
            <div class="text-[10px] uppercase tracking-wider text-emerald-400 font-bold mb-1">Net Profit</div>
            <div class="text-2xl font-black text-emerald-400">Rs {{ number_format($stats['net_profit']) }}</div>
            <div class="text-xs text-slate-500 mt-1">Margin: {{ $stats['profit_margin'] }}%</div>
        </div>

        <div class="rounded-2xl border border-violet-500/20 bg-gradient-to-b from-violet-500/[0.06] to-white/[0.01] p-5">
            <div class="text-[10px] uppercase tracking-wider text-violet-400 font-bold mb-1">Net Income</div>
            <div class="text-2xl font-black {{ $stats['net_income'] >= 0 ? 'text-violet-400' : 'text-red-400' }}">
                Rs {{ number_format($stats['net_income']) }}
            </div>
            <div class="text-xs text-slate-500 mt-1">Sales − Purchases</div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        {{-- Daily Trend --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <h3 class="text-base font-bold text-white mb-4">Daily Trend</h3>
            <div class="h-64">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>

        {{-- Monthly Trend --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <h3 class="text-base font-bold text-white mb-4">Monthly Trend (12 Months)</h3>
            <div class="h-64">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Products + Category Profit --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        {{-- Top Profitable Products --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <h3 class="text-base font-bold text-white mb-4">Top 10 Profitable Products</h3>
            <div class="space-y-2">
                @forelse($topProducts as $index => $item)
                <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3 hover:border-emerald-500/30 transition">
                    <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-cyan-500 text-white text-xs font-bold flex-shrink-0">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ $item->product?->name ?? 'Deleted' }}</div>
                        <div class="text-[11px] text-slate-500">{{ $item->total_qty }} sold · Rs {{ number_format($item->revenue) }} revenue</div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="text-sm font-bold text-emerald-400">+Rs {{ number_format($item->total_profit) }}</div>
                        <div class="text-[10px] text-slate-500">profit</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-sm">No sales in this period.</div>
                @endforelse
            </div>
        </div>

        {{-- Category Profit --}}
        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
            <h3 class="text-base font-bold text-white mb-4">Profit by Category</h3>
            <div class="space-y-2">
                @forelse($categoryProfit as $cat)
                <div class="flex items-center justify-between gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white truncate">{{ $cat['label'] }}</div>
                        <div class="text-[11px] text-slate-500">Revenue: Rs {{ number_format($cat['revenue']) }}</div>
                    </div>
                    <div class="text-sm font-bold text-emerald-400 flex-shrink-0">+Rs {{ number_format($cat['profit']) }}</div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-sm">No data.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Sales List --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] overflow-hidden">
        <div class="p-5 border-b border-white/[0.06]">
            <h3 class="text-base font-bold text-white">Sales History</h3>
            <p class="text-xs text-slate-500 mt-0.5">All sales in selected date range</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-white/[0.02] border-b border-white/[0.06]">
                    <tr>
                        <th class="text-left px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Date</th>
                        <th class="text-left px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Customer</th>
                        <th class="text-center px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Items</th>
                        <th class="text-right px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Amount</th>
                        <th class="text-right px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Profit</th>
                        <th class="text-right px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Discount</th>
                        <th class="text-right px-4 py-3 text-[10px] uppercase tracking-wider text-slate-500 font-bold">Net</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($salesList as $sale)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-4 py-3 text-slate-400">{{ $sale->sale_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-white font-medium">{{ $sale->customer_name }}</td>
                        <td class="px-4 py-3 text-center text-slate-400">{{ $sale->items_count }}</td>
                        <td class="px-4 py-3 text-right text-cyan-400 font-bold">Rs {{ number_format($sale->total_amount) }}</td>
                        <td class="px-4 py-3 text-right text-emerald-400 font-bold">Rs {{ number_format($sale->total_profit) }}</td>
                        <td class="px-4 py-3 text-right text-red-400">
                            @if($sale->discount > 0) − Rs {{ number_format($sale->discount) }} @else — @endif
                        </td>
                        <td class="px-4 py-3 text-right text-emerald-400 font-black">Rs {{ number_format($sale->net_profit) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-500">No sales in this period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($salesList->hasPages())
        <div class="p-4 border-t border-white/[0.06]">
            {{ $salesList->links() }}
        </div>
        @endif
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Daily Trend
        (function () {
            const ctx = document.getElementById('dailyChart');
            if (!ctx) return;
            const data = @json($dailyChart);
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => d.label),
                    datasets: [
                        { label: 'Sales', data: data.map(d => d.sales), borderColor: '#22d3ee', backgroundColor: 'rgba(34,211,238,0.1)', borderWidth: 2, fill: true, tension: 0.4, pointRadius: 3 },
                        { label: 'Purchases', data: data.map(d => d.purchases), borderColor: '#f97316', backgroundColor: 'rgba(249,115,22,0.1)', borderWidth: 2, fill: true, tension: 0.4, pointRadius: 3 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#94a3b8', usePointStyle: true, pointStyle: 'circle' } }, tooltip: { backgroundColor: '#0f0d14', callbacks: { label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString() } } },
                    scales: { x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', font: { size: 10 } } }, y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', callback: v => 'Rs ' + v.toLocaleString() } } }
                }
            });
        })();

        // Monthly Trend
        (function () {
            const ctx = document.getElementById('monthlyChart');
            if (!ctx) return;
            const data = @json($monthlyChart);
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(d => d.label),
                    datasets: [
                        { label: 'Sales', data: data.map(d => d.sales), backgroundColor: 'rgba(34,211,238,0.7)', borderColor: '#22d3ee', borderWidth: 2, borderRadius: 6 },
                        { label: 'Purchases', data: data.map(d => d.purchases), backgroundColor: 'rgba(249,115,22,0.7)', borderColor: '#f97316', borderWidth: 2, borderRadius: 6 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#94a3b8', usePointStyle: true, pointStyle: 'circle' } }, tooltip: { backgroundColor: '#0f0d14', callbacks: { label: ctx => ctx.dataset.label + ': Rs ' + ctx.parsed.y.toLocaleString() } } },
                    scales: { x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }, y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', callback: v => 'Rs ' + v.toLocaleString() } } }
                }
            });
        })();
    </script>
</x-app-layout>