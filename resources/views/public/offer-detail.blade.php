<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $offer->title }} — {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#08070d] text-slate-100 font-sans antialiased">
    <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="text-base font-bold">DIECAST<span class="text-violet-400">·</span>COLLECTORS</a>
            <a href="{{ route('offers.index') }}" class="text-sm text-slate-400 hover:text-white">← All Offers</a>
        </div>
    </nav>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                @if($offer->badge_text)
                <span class="inline-block rounded-full bg-{{ $offer->accent_color }}-500/20 border border-{{ $offer->accent_color }}-500/30 px-3 py-1 text-xs font-bold text-{{ $offer->accent_color }}-400 mb-3">{{ $offer->badge_text }}</span>
                @endif
                <h1 class="text-4xl sm:text-5xl font-black tracking-tight">{{ $offer->title }}</h1>
                @if($offer->description)
                <p class="mt-3 text-slate-400 max-w-3xl text-lg">{{ $offer->description }}</p>
                @endif
                @if($offer->ends_at)
                <div class="mt-4 inline-flex items-center gap-2 rounded-lg bg-red-500/10 border border-red-500/30 px-3 py-1.5 text-sm font-bold text-red-400">
                    ⏰ Ends {{ $offer->ends_at->format('d M, Y') }}
                </div>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($offer->items as $item)
                @php $product = $item->product; @endphp
                <div class="group overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] hover:border-{{ $offer->accent_color }}-500/40 hover:-translate-y-1 hover:shadow-2xl transition-all duration-300">
                    <div class="relative aspect-square overflow-hidden">
                        @if($product?->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $product->name }}">
                        @else
                        <div class="flex h-full items-center justify-center bg-white/[0.02]">
                            <svg class="h-20 w-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        </div>
                        @endif
                        <span class="absolute top-3 left-3 rounded-md bg-gradient-to-r from-red-500 to-red-600 px-2 py-1 text-[10px] font-black text-white">-{{ $item->discount_percentage }}%</span>
                    </div>
                    <div class="p-4">
                        <div class="font-bold text-sm text-white truncate">{{ $product?->name }}</div>
                        <div class="text-[11px] text-slate-500">{{ $product?->category?->name }}</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-lg font-black text-cyan-400">Rs {{ number_format($item->offer_price) }}</span>
                            <span class="text-xs text-slate-600 line-through">Rs {{ number_format($item->original_price) }}</span>
                        </div>
                        <a href="https://wa.me/{{ $store['whatsapp'] }}?text={{ urlencode('Hi! Order: ' . $product?->name . ' at Rs ' . number_format($item->offer_price) . ' (Offer: ' . $offer->title . ')') }}"
                            target="_blank" class="mt-3 w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-gradient-to-r from-emerald-500 to-emerald-600 px-3 py-2 text-xs font-bold text-white">
                            Order on WhatsApp
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</body>
</html>