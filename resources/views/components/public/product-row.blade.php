@props(['product'])

@php
    $image = $product->primaryImage ?? $product->images->first();
    $available = $product->is_available;
@endphp

{{-- Design C list row: photo left, tafseel right, WhatsApp button neeche --}}
<article class="group relative flex overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition hover:border-red-300 hover:shadow-md">
    {{-- Poori card product page par le jati hai; WhatsApp button is ke upar rehta hai --}}
    <a href="{{ route('products.show', $product->slug) }}" class="absolute inset-0 z-[1]" aria-label="{{ $product->name }}"></a>

    <div class="relative w-[38%] shrink-0 sm:w-48">
        @if($image)
            <img src="{{ $image->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover {{ $available ? '' : 'grayscale-[35%]' }}">
        @else
            <div class="flex h-full min-h-[7rem] w-full items-center justify-center bg-neutral-100">
                <svg class="h-12 w-12 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
            </div>
        @endif

        <x-public.condition-badge :condition="$product->condition" class="absolute left-2 top-2 z-[2]" />

        @if($product->has_discount && $available)
            <span class="absolute bottom-2 left-2 z-[2] rounded-md bg-red-600 px-1.5 py-0.5 text-[10px] font-black text-white">-{{ $product->discount_percentage }}%</span>
        @endif

        @if(! $available)
            <span class="absolute right-2 top-2 z-[2] rounded-md bg-neutral-900 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">Sold Out</span>
        @endif
    </div>

    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">
        <h3 class="line-clamp-2 text-sm font-bold leading-snug text-neutral-900 sm:text-base">{{ $product->name }}</h3>

        <p class="mt-1 truncate text-xs text-neutral-500">
            {{ $product->brand?->name ?? $product->category?->name ?? 'Diecast' }}
            @if($product->scale) · {{ $product->scale }} @endif
            · {{ $product->sku }}
        </p>

        <div class="mt-2 flex flex-wrap items-baseline gap-x-2 gap-y-1">
            <span class="text-lg font-black text-neutral-900">Rs {{ number_format($product->final_price) }}</span>
            @if($product->has_discount)
                <span class="text-xs font-medium text-neutral-400 line-through">Rs {{ number_format($product->selling_price) }}</span>
            @endif
        </div>

        <div class="mt-auto flex items-end justify-between gap-2 pt-3">
            @if($available)
                @if($product->stock_quantity <= 3)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-600">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span> Sirf {{ $product->stock_quantity }} bache
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Available
                    </span>
                @endif

                <a href="{{ \App\Support\WhatsApp::productOrderUrl($product) }}" target="_blank" rel="noopener noreferrer"
                   class="relative z-[2] inline-flex shrink-0 items-center gap-1.5 rounded-full bg-green-500 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-green-600">
                    <x-public.whatsapp-icon class="h-4 w-4" /> WhatsApp
                </a>
            @else
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span> Sold Out
                </span>

                <span class="inline-flex shrink-0 cursor-not-allowed items-center rounded-full bg-neutral-100 px-3.5 py-2 text-xs font-bold uppercase tracking-wide text-neutral-400">Sold Out</span>
            @endif
        </div>
    </div>
</article>
