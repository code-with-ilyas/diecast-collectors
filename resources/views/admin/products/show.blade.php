<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">{{ $product->name }}</h2>
                <p class="text-xs text-slate-500">{{ $product->sku }}</p>
            </div>
            <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold text-white">Edit</a>
        </div>
    </x-slot>

    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
        <p class="text-slate-400">{{ $product->description ?? 'No description' }}</p>
    </div>
</x-app-layout>