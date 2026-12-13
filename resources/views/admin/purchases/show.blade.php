<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Purchase #{{ str_pad($purchase->id, 4, '0', STR_PAD_LEFT) }}</h2>
                <p class="text-xs text-slate-500">{{ $purchase->purchase_date->format('d M Y') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.purchases.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.02] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.06] transition">
                    ← Back
                </a>
                <form method="POST" action="{{ route('admin.purchases.destroy', $purchase) }}" onsubmit="return confirm('Delete this purchase record?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-500/20 bg-red-500/5 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-500/10 transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Supplier Info --}}
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                <h3 class="text-sm font-bold text-white mb-4">Supplier Information</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Supplier</div>
                        <div class="text-white font-semibold mt-1">{{ $purchase->supplier_name ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Phone</div>
                        <div class="text-white font-semibold mt-1">{{ $purchase->supplier_phone ?? '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- Items --}}
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] overflow-hidden">
                <div class="border-b border-white/[0.06] p-4">
                    <h3 class="text-sm font-bold text-white">Items Purchased</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-white/[0.06] bg-white/[0.02]">
                            <tr>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Product</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Qty</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Cost/Unit</th>
                                <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @foreach($purchase->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $item->product_name }}</div>
                                    @if($item->product)
                                    <div class="text-[10px] text-slate-500 font-mono">{{ $item->product->sku }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-white">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-slate-400">Rs {{ number_format($item->cost_price) }}</td>
                                <td class="px-4 py-3 font-bold text-cyan-400">Rs {{ number_format($item->total) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($purchase->notes)
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                <h3 class="text-sm font-bold text-white mb-2">Notes</h3>
                <p class="text-slate-400 text-sm">{{ $purchase->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Summary --}}
        <div>
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 sticky top-24">
                <h3 class="text-sm font-bold text-white mb-4">Summary</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Total Items</span>
                        <span class="font-bold text-white">{{ $purchase->total_items }}</span>
                    </div>
                    <div class="border-t border-white/10 pt-3 flex justify-between">
                        <span class="font-bold text-white">Total Amount</span>
                        <span class="font-bold text-cyan-400 text-lg">Rs {{ number_format($purchase->total_amount) }}</span>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-lg border border-slate-500/30 bg-slate-500/10 text-xs text-slate-400">
                    📝 Record only — stock manually manage karein
                </div>

                <div class="mt-4 pt-4 border-t border-white/10 text-xs text-slate-500">
                    <div class="flex justify-between">
                        <span>Recorded:</span>
                        <span class="text-white font-semibold">{{ $purchase->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>