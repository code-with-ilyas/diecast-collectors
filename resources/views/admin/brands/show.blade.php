<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">{{ $brand->name }}</h2>
                <p class="text-xs text-slate-500 font-mono">{{ $brand->slug }} · {{ $brand->products_count }} products</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" target="_blank" class="rounded-lg bg-white/[0.06] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.1] transition">
                    Shop Par Dekhen
                </a>
                <a href="{{ route('admin.brands.edit', $brand) }}" class="rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    Edit Brand
                </a>
            </div>
        </div>
    </x-slot>

    @if($brand->description)
    <div class="mb-4 rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4 text-sm text-slate-300">
        {{ $brand->description }}
    </div>
    @endif

    {{-- Brand products --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
        <h3 class="text-sm font-bold text-white mb-3">Is Brand Ke Products</h3>

        @if($products->count() > 0)
        <div class="space-y-2">
            @foreach($products as $product)
            <div class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3">
                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-white/[0.04]">
                    @if($product->display_image)
                        <img src="{{ $product->display_image->thumbnail_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-semibold text-white">{{ $product->name }}</div>
                    <div class="text-[11px] text-slate-500">{{ $product->sku }} · {{ $product->condition_label }} · Stock: {{ $product->stock_quantity }}</div>
                </div>
                <div class="text-sm font-bold text-cyan-400">Rs. {{ number_format($product->final_price) }}</div>
                <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-violet-500/20 hover:text-violet-400 transition" title="Edit">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
            </div>
            @endforeach
        </div>

        @if($products->hasPages())
        <div class="mt-4">
            {{ $products->links() }}
        </div>
        @endif
        @else
        <p class="text-sm text-slate-500">Is brand ka abhi koi product nahi hai.</p>
        @endif
    </div>
</x-app-layout>
