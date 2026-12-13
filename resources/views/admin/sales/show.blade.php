<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Sale #{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}</h2>
                <p class="text-xs text-slate-500">{{ $sale->sale_date->format('d M Y') }}</p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.sales.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.02] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.06] transition">
                    ← Back
                </a>
                <a href="{{ route('admin.sales.invoice.preview', $sale) }}" class="inline-flex items-center gap-2 rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-500/20 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Preview Invoice
                </a>
                <a href="{{ route('admin.sales.invoice.download', $sale) }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download PDF
                </a>
                <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}" onsubmit="return confirm('Delete this sale? Stock will be restored.')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-500/20 bg-red-500/5 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-500/10 transition">
                        Delete Sale
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Customer + Items --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Customer Info --}}
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                <h3 class="text-sm font-bold text-white mb-4">Customer Information</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Name</div>
                        <div class="text-white font-semibold mt-1">{{ $sale->customer_name }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Phone</div>
                        <div class="text-white font-semibold mt-1">{{ $sale->customer_phone ?? '—' }}</div>
                    </div>
                    @if($sale->customer_address)
                    <div class="col-span-2">
                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Address</div>
                        <div class="text-white mt-1">{{ $sale->customer_address }}</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Items Table --}}
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] overflow-hidden">
                <div class="border-b border-white/[0.06] p-4">
                    <h3 class="text-sm font-bold text-white">Items Sold</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-white/[0.06] bg-white/[0.02]">
                            <tr>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Product</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Qty</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Price</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Cost</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Total</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Profit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @foreach($sale->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $item->product->name ?? 'Deleted Product' }}</div>
                                    <div class="text-[10px] text-slate-500 font-mono">{{ $item->product->sku ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-white">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-cyan-400">Rs {{ number_format($item->selling_price) }}</td>
                                <td class="px-4 py-3 text-slate-500">Rs {{ number_format($item->cost_price) }}</td>
                                <td class="px-4 py-3 font-bold text-white">Rs {{ number_format($item->total) }}</td>
                                <td class="px-4 py-3 font-bold text-emerald-400">Rs {{ number_format($item->profit) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($sale->notes)
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                <h3 class="text-sm font-bold text-white mb-2">Notes</h3>
                <p class="text-slate-400 text-sm">{{ $sale->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Right: Summary --}}
        <div>
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 sticky top-24">
                <h3 class="text-sm font-bold text-white mb-4">Summary</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Total Amount</span>
                        <span class="font-bold text-white">Rs {{ number_format($sale->total_amount) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>Total Cost</span>
                        <span class="font-bold text-slate-500">Rs {{ number_format($sale->total_cost) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>Total Profit</span>
                        <span class="font-bold text-emerald-400">Rs {{ number_format($sale->total_profit) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>Discount</span>
                        <span class="font-bold text-red-400">Rs {{ number_format($sale->discount) }}</span>
                    </div>
                    <div class="border-t border-white/10 pt-3 flex justify-between">
                        <span class="font-bold text-white">Net Profit</span>
                        <span class="font-bold text-emerald-400 text-lg">Rs {{ number_format($sale->net_profit) }}</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 text-xs text-slate-500">
                    <div class="flex justify-between mb-1">
                        <span>Items Count:</span>
                        <span class="text-white font-semibold">{{ $sale->items->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Recorded:</span>
                        <span class="text-white font-semibold">{{ $sale->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>