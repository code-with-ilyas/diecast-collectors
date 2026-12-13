<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} — {{ config('app.name', 'Diecast Collectors By Faizan') }}</title>
    <meta name="description" content="{{ Str::limit($product->description ?? 'Premium diecast model — ' . $product->name, 160) }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ Str::limit($product->description ?? '', 160) }}">
    <meta property="og:type" content="product">
    @if($product->primaryImage)
    <meta property="og:image" content="{{ asset('storage/' . $product->primaryImage->image_path) }}">
    @endif

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#08070d] text-slate-100 font-sans antialiased selection:bg-violet-500/30 scroll-smooth">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-cyan-400 shadow-lg shadow-violet-500/40">
                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                    </div>
                    <span class="text-base font-bold tracking-tight">DIECAST<span class="text-violet-400">·</span>COLLECTORS</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition">Home</a>
                    <a href="{{ route('shop.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition">Shop</a>
                </div>

                <div class="flex items-center gap-2">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        <span class="hidden sm:inline">Login</span>
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- BREADCRUMB --}}
    <div class="border-b border-white/[0.04] py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-slate-500 flex-wrap">
                <a href="{{ route('home') }}" class="hover:text-violet-400 transition">Home</a>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('shop.index') }}" class="hover:text-violet-400 transition">Shop</a>
                @if($product->category)
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-violet-400 transition">{{ $product->category->name }}</a>
                @endif
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-white truncate max-w-[200px]">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    {{-- PRODUCT DETAIL --}}
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12">

                {{-- LEFT: IMAGE GALLERY WITH LIGHTBOX --}}
                <div>
                    {{-- Main Image — Clickable for Zoom --}}
                    <div class="relative aspect-square rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-white/[0.01] backdrop-blur-sm overflow-hidden shadow-2xl shadow-violet-500/20 mb-4 group cursor-zoom-in"
                        onclick="openLightbox(getCurrentImageIndex())">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(139,92,246,0.35),transparent_60%)]"></div>
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(34,211,238,0.25),transparent_60%)]"></div>
                        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:32px_32px]"></div>

                        <div class="relative flex h-full items-center justify-center">
                            @if($product->images->count() > 0)
                            <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover transition-all duration-300 group-hover:scale-105">
                            @else
                            <svg class="h-48 w-48 text-white/30" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                            @endif
                        </div>

                        {{-- Zoom hint --}}
                        @if($product->images->count() > 0)
                        <div class="absolute bottom-4 left-4 right-4 flex justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-black/70 backdrop-blur-sm px-3 py-1.5 text-xs font-bold text-white shadow-lg">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Click to zoom
                            </span>
                        </div>
                        @endif

                        @if($product->is_available)
                        <span class="absolute top-4 right-4 inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-bold tracking-[0.1em] backdrop-blur-sm bg-emerald-500/20 text-emerald-400 border border-emerald-500/40">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            AVAILABLE
                        </span>
                        @else
                        <span class="absolute top-4 right-4 inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-bold tracking-[0.1em] backdrop-blur-sm bg-red-500/20 text-red-400 border border-red-500/40">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                            SOLD
                        </span>
                        @endif
                    </div>

                    {{-- Thumbnails --}}
                    @if($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($product->images as $index => $image)
                        <button onclick="event.stopPropagation(); changeImage({{ $index }})"
                            data-thumb-index="{{ $index }}"
                            class="thumb-btn aspect-square rounded-lg border-2 border-white/10 overflow-hidden hover:border-violet-500/70 transition-all duration-200 {{ $index === 0 ? 'border-violet-500 ring-2 ring-violet-500/30' : '' }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- RIGHT: PRODUCT INFO --}}
                <div>
                    @if($product->category)
                    <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}"
                        class="inline-flex items-center gap-1 text-xs font-bold uppercase tracking-[0.15em] text-violet-400 hover:text-violet-300 mb-3">
                        {{ $product->category->name }}
                    </a>
                    @endif

                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white mb-4">
                        {{ $product->name }}
                    </h1>

                    <div class="text-xs text-slate-500 font-mono mb-4">SKU: {{ $product->sku }}</div>

                    <div class="flex items-baseline gap-3 mb-6 pb-6 border-b border-white/10 flex-wrap">
                        @if($product->has_discount)
                        <div class="text-4xl font-black text-cyan-400">Rs {{ number_format($product->discount_price) }}</div>
                        <div class="text-lg text-slate-600 line-through">Rs {{ number_format($product->selling_price) }}</div>
                        <span class="rounded-md bg-red-500 px-2 py-1 text-xs font-bold text-white">-{{ $product->discount_percentage }}%</span>
                        @else
                        <div class="text-4xl font-black text-cyan-400">Rs {{ number_format($product->selling_price) }}</div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-6">
                        @if($product->brand)
                        <div class="rounded-lg border border-white/10 bg-white/[0.02] p-3">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Brand</div>
                            <div class="text-sm font-semibold text-white mt-1">{{ $product->brand }}</div>
                        </div>
                        @endif
                        @if($product->series)
                        <div class="rounded-lg border border-white/10 bg-white/[0.02] p-3">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Series</div>
                            <div class="text-sm font-semibold text-white mt-1">{{ $product->series }}</div>
                        </div>
                        @endif
                        @if($product->scale)
                        <div class="rounded-lg border border-white/10 bg-white/[0.02] p-3">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Scale</div>
                            <div class="text-sm font-semibold text-white mt-1">{{ $product->scale }}</div>
                        </div>
                        @endif
                        <div class="rounded-lg border border-white/10 bg-white/[0.02] p-3">
                            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Condition</div>
                            <div class="text-sm font-semibold text-white mt-1">{{ ucfirst($product->condition) }}</div>
                        </div>
                    </div>

                    @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Description</h3>
                        <p class="text-slate-300 leading-relaxed text-sm">{{ $product->description }}</p>
                    </div>
                    @endif

                    @if($product->is_available)
                    <div class="space-y-3">
                        <a href="https://api.whatsapp.com/send?phone={{ $store['whatsapp'] }}&text={{ urlencode($whatsappMessage) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-4 font-bold text-white shadow-lg shadow-emerald-500/30 hover:from-emerald-400 hover:to-emerald-500 hover:shadow-emerald-500/50 hover:-translate-y-0.5 transition-all duration-200 text-base">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Order on WhatsApp
                        </a>

                        <div class="text-center text-xs text-slate-500 flex items-center justify-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3 w-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Direct contact
                            </span>
                            <span>·</span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3 w-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Auto-filled details
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-6 text-center">
                        <div class="text-2xl font-black text-red-400 mb-2">SOLD</div>
                        <p class="text-sm text-slate-400 mb-4">Yeh product bik chuka hai</p>
                        <a href="https://api.whatsapp.com/send?phone={{ $store['whatsapp'] }}&text={{ urlencode('Assalam-o-Alaikum! Kya aap ke paas ' . $product->name . ' jaisa koi aur model hai?') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                            Ask for Similar
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== LIGHTBOX / ZOOM MODAL ===== --}}
    @if($product->images->count() > 0)
    <div id="lightbox" class="hidden fixed inset-0 z-[100] bg-black/95 backdrop-blur-md">
        {{-- Close Button --}}
        <button onclick="closeLightbox()" class="absolute top-4 right-4 z-10 flex h-12 w-12 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-all" title="Close (Esc)">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Image Counter --}}
        <div class="absolute top-5 left-1/2 -translate-x-1/2 z-10 rounded-full bg-black/60 backdrop-blur-sm px-4 py-1.5 text-sm font-bold text-white">
            <span id="lightboxCounter">1 / {{ $product->images->count() }}</span>
        </div>

        {{-- Prev Arrow --}}
        @if($product->images->count() > 1)
        <button onclick="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 z-10 flex h-14 w-14 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-all" title="Previous (←)">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>

        {{-- Next Arrow --}}
        <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 z-10 flex h-14 w-14 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-all" title="Next (→)">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        @endif

        {{-- Image Container --}}
        <div class="flex h-full w-full items-center justify-center p-4 sm:p-12" onclick="if(event.target === this) closeLightbox()">
            <img id="lightboxImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain rounded-lg shadow-2xl">
        </div>

        {{-- Thumbnails Bar --}}
        @if($product->images->count() > 1)
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2 rounded-2xl bg-black/60 backdrop-blur-sm p-2 max-w-[90vw] overflow-x-auto">
            @foreach($product->images as $index => $image)
            <button onclick="setLightboxImage({{ $index }})" data-lb-thumb="{{ $index }}"
                class="lb-thumb h-14 w-14 flex-shrink-0 rounded-lg overflow-hidden border-2 {{ $index === 0 ? 'border-white' : 'border-white/20 hover:border-white/50' }} transition-all">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="h-full w-full object-cover">
            </button>
            @endforeach
        </div>
        @endif
    </div>
    @endif

    {{-- ===== REVIEWS SECTION ===== --}}
    <section class="py-12 border-t border-white/[0.04]" id="reviews">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('review_success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400 flex items-center gap-2">
                <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('review_success') }}
            </div>
            @endif

            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Review Form --}}
                <div class="lg:col-span-1">
                    <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6">
                        <h3 class="text-lg font-black text-white mb-1">Write a Review</h3>
                        <p class="text-xs text-slate-500 mb-5">Share your experience with this model</p>

                        @if($errors->any())
                        <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 p-3 text-xs text-red-400">
                            {{ $errors->first() }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('reviews.store') }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Your Name *</label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                                    class="w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">City</label>
                                <input type="text" name="customer_city" value="{{ old('customer_city') }}" placeholder="e.g. Karachi"
                                    class="w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Rating *</label>
                                <div class="flex gap-1">
                                    @for($i = 5; $i >= 1; $i--)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" {{ old('rating', 5) == $i ? 'checked' : '' }}>
                                        <svg class="h-7 w-7 text-slate-700 peer-checked:text-amber-400 hover:text-amber-500 transition" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </label>
                                    @endfor
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Your Review *</label>
                                <textarea name="message" rows="4" required minlength="10" maxlength="1000"
                                    placeholder="Share your experience..."
                                    class="w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50 resize-none">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-amber-500/30 hover:from-amber-400 hover:to-orange-400 transition">
                                Submit Review
                            </button>
                            <p class="text-[10px] text-center text-slate-500">Review admin approval ke baad publish hoga</p>
                        </form>
                    </div>
                </div>

                {{-- Reviews List --}}
                <div class="lg:col-span-2">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-white">Customer Reviews</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $reviews->count() }} {{ $reviews->count() == 1 ? 'review' : 'reviews' }}</p>
                        </div>
                        @if($reviewStats['avg_rating'] > 0)
                        <div class="flex items-center gap-3 rounded-2xl border border-amber-500/30 bg-amber-500/[0.08] px-5 py-3">
                            <div class="text-3xl font-black text-amber-400">{{ $reviewStats['avg_rating'] }}</div>
                            <div>
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="h-4 w-4 {{ $i <= round($reviewStats['avg_rating']) ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $reviewStats['total'] }} total</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @forelse($reviews as $review)
                        <div class="rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-5">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-amber-500 to-orange-500 text-white font-bold flex-shrink-0">
                                    {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <div class="font-bold text-white text-sm">{{ $review->customer_name }}</div>
                                        <span class="text-[10px] text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center gap-0.5 mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                        @if($review->customer_city)
                                        <span class="text-[10px] text-slate-500 ml-1">📍 {{ $review->customer_city }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-slate-300 leading-relaxed">{{ $review->message }}</p>
                        </div>
                        @empty
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-12 text-center">
                            <div class="text-5xl mb-3">💬</div>
                            <h4 class="text-lg font-bold text-white mb-2">No reviews yet</h4>
                            <p class="text-sm text-slate-500">Be the first to review this model!</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- RELATED PRODUCTS --}}
    @if($relatedProducts->count() > 0)
    <section class="py-12 border-t border-white/[0.04]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <div class="text-xs font-bold uppercase tracking-[0.25em] text-cyan-400 mb-2">You May Also Like</div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Related Models</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related->slug) }}" class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] transition-all duration-300 hover:border-cyan-400/40 hover:-translate-y-1">
                    <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-violet-500/[0.08] to-cyan-500/[0.08]">
                        <div class="relative flex h-full items-center justify-center">
                            @if($related->primaryImage)
                            <img src="{{ asset('storage/' . $related->primaryImage->image_path) }}" alt="{{ $related->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                            <svg class="h-16 w-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                            @endif
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="truncate font-bold text-sm text-white">{{ $related->name }}</div>
                        <div class="mt-1 text-sm font-black text-cyan-400">Rs {{ number_format($related->final_price) }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- WhatsApp Float --}}
    <a href="https://api.whatsapp.com/send?phone={{ $store['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-2xl shadow-emerald-500/50 transition-all duration-300 hover:scale-110">
        <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
    </a>

    <script>
        // ===== Image Gallery Logic =====
        const productImages = [
            @foreach($product->images as $image)
            "{{ asset('storage/' . $image->image_path) }}",
            @endforeach
        ];

        let currentImageIndex = 0;

        function changeImage(index) {
            if (typeof index !== 'number') {
                // Legacy support - if src string passed
                const foundIndex = productImages.indexOf(index);
                index = foundIndex >= 0 ? foundIndex : 0;
            }

            if (index < 0 || index >= productImages.length) return;

            currentImageIndex = index;
            const mainImage = document.getElementById('mainImage');
            if (mainImage) {
                mainImage.style.opacity = '0';
                setTimeout(() => {
                    mainImage.src = productImages[index];
                    mainImage.style.opacity = '1';
                }, 150);
            }

            // Update thumbnail highlights
            document.querySelectorAll('.thumb-btn').forEach((btn, i) => {
                if (i === index) {
                    btn.classList.add('border-violet-500', 'ring-2', 'ring-violet-500/30');
                    btn.classList.remove('border-white/10');
                } else {
                    btn.classList.remove('border-violet-500', 'ring-2', 'ring-violet-500/30');
                    btn.classList.add('border-white/10');
                }
            });
        }

        function getCurrentImageIndex() {
            return currentImageIndex;
        }

        // ===== Lightbox Logic =====
        let lightboxIndex = 0;

        function openLightbox(index) {
            if (productImages.length === 0) return;
            const lightbox = document.getElementById('lightbox');
            if (!lightbox) return;

            lightboxIndex = index >= 0 && index < productImages.length ? index : 0;
            updateLightbox();

            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            if (!lightbox) return;
            lightbox.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function setLightboxImage(index) {
            if (index < 0 || index >= productImages.length) return;
            lightboxIndex = index;
            updateLightbox();
        }

        function nextImage() {
            if (productImages.length === 0) return;
            lightboxIndex = (lightboxIndex + 1) % productImages.length;
            updateLightbox();
        }

        function prevImage() {
            if (productImages.length === 0) return;
            lightboxIndex = (lightboxIndex - 1 + productImages.length) % productImages.length;
            updateLightbox();
        }

        function updateLightbox() {
            const img = document.getElementById('lightboxImage');
            const counter = document.getElementById('lightboxCounter');

            if (img) img.src = productImages[lightboxIndex];
            if (counter) counter.textContent = (lightboxIndex + 1) + ' / ' + productImages.length;

            // Update thumbnail highlights in lightbox
            document.querySelectorAll('.lb-thumb').forEach((btn, i) => {
                if (i === lightboxIndex) {
                    btn.classList.add('border-white');
                    btn.classList.remove('border-white/20');
                } else {
                    btn.classList.remove('border-white');
                    btn.classList.add('border-white/20');
                }
            });

            // Sync main image
            changeImage(lightboxIndex);
        }

        // ===== Keyboard Support =====
        document.addEventListener('keydown', function(e) {
            const lightbox = document.getElementById('lightbox');
            if (!lightbox || lightbox.classList.contains('hidden')) return;

            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevImage();
            if (e.key === 'ArrowRight') nextImage();
        });
    </script>

</body>

</html>