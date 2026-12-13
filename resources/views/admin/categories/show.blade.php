<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">{{ $category->name }}</h2>
                <p class="text-xs text-slate-500">{{ $category->slug }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold text-white">Edit</a>
                <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-sm font-semibold text-slate-400">Back</a>
            </div>
        </div>
    </x-slot>

    {{-- Category info --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5">
            <div class="text-xs text-slate-500 mb-1">Products</div>
            <div class="text-3xl font-black text-cyan-400">{{ $category->products_count }}</div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5">
            <div class="text-xs text-slate-500 mb-1">Status</div>
            <div class="text-lg font-bold {{ $category->is_active ? 'text-emerald-400' : 'text-red-400' }}">
                {{ $category->is_active ? 'Active' : 'Inactive' }}
            </div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5">
            <div class="text-xs text-slate-500 mb-1">Sort Order</div>
            <div class="text-3xl font-black text-white">{{ $category->sort_order }}</div>
        </div>
    </div>

    {{-- Products list --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] overflow-hidden">
        <div class="border-b border-white/[0.06] p-4">
            <h3 class="text-sm font-bold text-white">Products in this category</h3>
        </div>
        @if($products->count() > 0)
        <div class="divide-y divide-white/[0.04]">
            @foreach($products as $product)
            <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center justify-between p-4 hover:bg-white/[0.02] transition">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-500/10">
                        <svg class="h-5 w-5 text-violet-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-white">{{ $product->name }}</div>
                        <div class="text-[10px] text-slate-500 font-mono">{{ $product->sku }}</div>
                    </div>
                </div>
                <div class="text-sm font-bold text-cyan-400">Rs {{ number_format($product->selling_price) }}</div>
            </a>
            @endforeach
        </div>
        @if($products->hasPages())
        <div class="border-t border-white/[0.06] p-4">{{ $products->links() }}</div>
        @endif
        @else
        <div class="p-12 text-center text-slate-500">
            No products in this category yet.
        </div>
        @endif
    </div>
</x-app-layout>