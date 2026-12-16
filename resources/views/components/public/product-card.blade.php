@props(['product'])

@php
    $image = $product->primaryImage ?? $product->images->first();
    $available = $product->is_available;
@endphp

{{-- Grid card (home / related products ke liye) --}}
<article class="group relative flex flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition hover:border-red-300 hover:shadow-md">
    <a href="{{ route('products.show', $product->slug) }}" class="absolute inset-0 z-[1]" aria-label="{{ $product->name }}"></a>

    <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
        @if($image)
            <img src="{{ $image->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105 {{ $available ? '' : 'grayscale-[35%]' }}">
        @else
            <div class="flex h-full w-full items-center justify-center">
                <svg class="h-14 w-14 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
            </div>
        @endif

        <x-public.condition-badge :condition="$product->condition" class="absolute left-2 top-2 z-[2]" />

        @if($product->has_discount && $available)
            <span class="absolute right-2 top-2 z-[2] rounded-md bg-red-600 px-1.5 py-0.5 text-[10px] font-black text-white">-{{ $product->discount_percentage }}%</span>
        @endif

        @if(! $available)
            <span class="absolute right-2 top-2 z-[2] rounded-md bg-neutral-900 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">Sold Out</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <h3 class="line-clamp-2 text-sm font-bold leading-snug text-neutral-900">{{ $product->name }}</h3>

        <p class="mt-1 truncate text-xs text-neutral-500">
            {{ $product->brand?->name ?? $product->category?->name ?? 'Diecast' }}
            @if($product->scale) · {{ $product->scale }} @endif
        </p>

        <div class="mt-2 flex flex-wrap items-baseline gap-x-2">
            <span class="text-base font-black text-neutral-900">Rs {{ number_format($product->final_price) }}</span>
            @if($product->has_discount)
                <span class="text-xs font-medium text-neutral-400 line-through">Rs {{ number_format($product->selling_price) }}</span>
            @endif
        </div>

        <div class="mt-auto pt-3">
            @if($available)
                <a href="{{ \App\Support\WhatsApp::productOrderUrl($product) }}" target="_blank" rel="noopener noreferrer"
                   class="relative z-[2] flex w-full items-center justify-center gap-1.5 rounded-full bg-green-500 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-green-600">
                    <x-public.whatsapp-icon class="h-4 w-4" /> Order on WhatsApp
                </a>
            @else
                <span class="flex w-full cursor-not-allowed items-center justify-center rounded-full bg-neutral-100 px-3 py-2 text-xs font-bold uppercase tracking-wide text-neutral-400">Sold Out</span>
            @endif
        </div>
    </div>
</article>
