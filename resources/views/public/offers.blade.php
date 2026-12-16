@extends('layouts.public')

@section('title', 'Special Offers — ' . $storeName)
@section('meta_description', 'Limited time diecast offers — discounted models par WhatsApp se order karen.')

@section('content')

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">
            <span class="h-2 w-2 rounded-full bg-red-600"></span> Limited Time Deals
        </div>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl">Special <span class="text-red-600">Offers</span></h1>
        <p class="mt-2 max-w-2xl text-neutral-500">Discounted models — offer khatam honay se pehle WhatsApp par order kar lein.</p>

        @if($offers->count() > 0)
            <div class="mt-8 space-y-10">
                @foreach($offers as $offer)
                    <div class="rounded-3xl border border-red-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                @if($offer->badge_text)
                                    <span class="inline-block rounded-full bg-red-600 px-3 py-1 text-[11px] font-black uppercase tracking-wide text-white">{{ $offer->badge_text }}</span>
                                @endif
                                <h2 class="mt-2 text-2xl font-black tracking-tight text-neutral-900">{{ $offer->title }}</h2>
                                @if($offer->description)
                                    <p class="mt-1 max-w-2xl text-sm text-neutral-500">{{ $offer->description }}</p>
                                @endif
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                @if($offer->ends_at)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Ends {{ $offer->ends_at->format('d M, Y') }}
                                    </span>
                                @endif
                                <a href="{{ route('offers.show', $offer->slug) }}" class="text-sm font-bold text-red-600 hover:text-red-700">Offer Dekhen →</a>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                            @foreach($offer->items as $item)
                                @php $product = $item->product; @endphp
                                @if($product)
                                    <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white transition hover:border-red-300 hover:shadow-md">
                                        <a href="{{ route('products.show', $product->slug) }}" class="absolute inset-0 z-[1]" aria-label="{{ $product->name }}"></a>

                                        <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
                                            @if($product->display_image)
                                                <img src="{{ $product->display_image->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center">
                                                    <svg class="h-14 w-14 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                                </div>
                                            @endif
                                            <x-public.condition-badge :condition="$product->condition" class="absolute left-2 top-2 z-[2]" />
                                            @if($item->discount_percentage > 0)
                                                <span class="absolute right-2 top-2 z-[2] rounded-md bg-red-600 px-1.5 py-0.5 text-[10px] font-black text-white">-{{ $item->discount_percentage }}%</span>
                                            @endif
                                        </div>

                                        <div class="flex flex-1 flex-col p-3 sm:p-4">
                                            <h3 class="line-clamp-2 text-sm font-bold leading-snug text-neutral-900">{{ $product->name }}</h3>
                                            <p class="mt-1 truncate text-xs text-neutral-500">{{ $product->category?->name }} · {{ $product->sku }}</p>

                                            <div class="mt-2 flex flex-wrap items-baseline gap-x-2">
                                                <span class="text-base font-black text-red-600">Rs {{ number_format($item->offer_price) }}</span>
                                                <span class="text-xs font-medium text-neutral-400 line-through">Rs {{ number_format($item->original_price) }}</span>
                                            </div>

                                            <div class="mt-auto pt-3">
                                                <a href="{{ \App\Support\WhatsApp::offerOrderUrl($offer, $item) }}" target="_blank" rel="noopener noreferrer"
                                                   class="relative z-[2] flex w-full items-center justify-center gap-1.5 rounded-full bg-green-500 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-green-600">
                                                    <x-public.whatsapp-icon class="h-4 w-4" /> Order on WhatsApp
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-2xl border border-neutral-200 bg-white p-12 text-center shadow-sm">
                <h3 class="text-lg font-bold text-neutral-900">Abhi koi offer nahi chal rahi</h3>
                <p class="mt-1 text-sm text-neutral-500">Shop par tamam models dekhen — nayi offers yahan nazar ayengi.</p>
                <a href="{{ route('shop.index') }}" class="mt-5 inline-flex rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-red-700">Shop Dekhen</a>
            </div>
        @endif
    </section>

@endsection
