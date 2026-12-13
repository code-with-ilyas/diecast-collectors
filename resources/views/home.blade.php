<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Diecast Collectors By Faizan') }}</title>
    <meta name="description" content="Premium Hot Wheels & Diecast Models in Pakistan.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#08070d] text-slate-100 font-sans antialiased selection:bg-violet-500/30 scroll-smooth">

    {{-- ===== NAVBAR ===== --}}
    <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="#hero" class="flex items-center gap-2.5 group">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-cyan-400 shadow-lg shadow-violet-500/40 group-hover:shadow-violet-500/60 transition-all duration-300">
                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" />
                        </svg>
                    </div>
                    <span class="text-base font-bold tracking-tight">DIECAST<span class="text-violet-400">·</span>COLLECTORS</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="#hero" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-white bg-white/[0.06] transition">Home</a>
                    <a href="#categories" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Categories</a>
                    <a href="#products" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Latest Arrivals</a>
                    <a href="{{ route('shop.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Shop</a>
                    <a href="#offers" class="relative rounded-lg px-3.5 py-2 text-sm font-semibold text-red-400 hover:text-red-300 hover:bg-red-500/[0.08] transition-colors inline-flex items-center gap-1.5">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75 animate-ping"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-red-400"></span>
                        </span>
                        Offers
                    </a>
                    <a href="#gallery" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Gallery</a>
                    <a href="#reviews" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Reviews</a>
                    <a href="#blog" class="rounded-lg px-3.5 py-2 text-sm font-medium text-blue-400 hover:text-blue-300 hover:bg-blue-500/[0.08] transition-colors">Blog</a>
                    <a href="#about" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">About</a>
                    <a href="#contact" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition-colors">Contact</a>
                </div>

                <div class="flex items-center gap-2">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 hover:shadow-violet-500/50 transition-all duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 hover:shadow-violet-500/50 transition-all duration-200">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span class="hidden sm:inline">Login</span>
                    </a>
                    @endauth
                    <button id="mobileMenuBtn" class="md:hidden rounded-lg p-2 text-slate-400 hover:text-white hover:bg-white/[0.04] transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="hidden md:hidden pb-4 space-y-1">
                <a href="#hero" class="block rounded-lg px-3 py-2 text-sm font-semibold text-white bg-white/[0.06]">Home</a>
                <a href="#categories" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Categories</a>
                <a href="#products" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Latest Arrivals</a>
                <a href="{{ route('shop.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Shop</a>
                <a href="#offers" class="block rounded-lg px-3 py-2 text-sm font-semibold text-red-400 hover:text-red-300 hover:bg-red-500/[0.08]">🔥 Offers</a>
                <a href="#gallery" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Gallery</a>
                <a href="#reviews" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Reviews</a>
                <a href="#blog" class="block rounded-lg px-3 py-2 text-sm font-medium text-blue-400 hover:text-blue-300 hover:bg-blue-500/[0.08]">📝 Blog</a>
                <a href="#about" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">About</a>
                <a href="#contact" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Contact</a>
            </div>
        </div>
    </nav>

    {{-- ===== HERO ===== --}}
    <section id="hero" class="relative overflow-hidden scroll-mt-20">
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 left-1/4 h-[500px] w-[500px] rounded-full bg-violet-600/20 blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 h-[400px] w-[400px] rounded-full bg-cyan-500/15 blur-[100px]"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:64px_64px] opacity-40"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8 lg:py-32">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-violet-500/30 bg-violet-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.15em] text-violet-300">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-violet-400 opacity-75 animate-ping"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-violet-400"></span>
                        </span>
                        {{ $hero['badge'] }}
                    </div>

                    <h1 class="text-5xl font-black tracking-tight sm:text-6xl lg:text-7xl leading-[1.05]">
                        {{ $hero['title_line1'] }}
                        <span class="block bg-gradient-to-r from-violet-400 via-fuchsia-400 to-cyan-400 bg-clip-text text-transparent">
                            {{ $hero['title_line2'] }}
                        </span>
                    </h1>

                    <p class="mt-6 max-w-lg text-lg text-slate-400 leading-relaxed">
                        {{ $hero['subtitle'] }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-violet-500/40 hover:from-violet-500 hover:to-cyan-400 hover:shadow-violet-500/60 hover:-translate-y-0.5 transition-all duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            {{ $hero['btn_primary'] }}
                        </a>
                        <a href="#categories" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.02] px-6 py-3.5 font-semibold text-white hover:bg-white/[0.06] hover:-translate-y-0.5 transition-all duration-200">
                            {{ $hero['btn_secondary'] }}
                        </a>
                    </div>

                    <div class="mt-12 flex gap-8 sm:gap-12">
                        <div>
                            <div class="text-3xl font-black text-white">{{ $totalProducts }}<span class="text-violet-400">+</span></div>
                            <div class="text-[11px] uppercase tracking-[0.15em] text-slate-500 font-semibold mt-1">{{ $statsLabels['models'] }}</div>
                        </div>
                        <div class="border-l border-white/[0.06] pl-8 sm:pl-12">
                            <div class="text-3xl font-black text-white">{{ $totalCategories }}<span class="text-violet-400">+</span></div>
                            <div class="text-[11px] uppercase tracking-[0.15em] text-slate-500 font-semibold mt-1">{{ $statsLabels['categories'] }}</div>
                        </div>
                        <div class="border-l border-white/[0.06] pl-8 sm:pl-12">
                            <div class="text-3xl font-black text-white">{{ $totalSold }}<span class="text-cyan-400">✓</span></div>
                            <div class="text-[11px] uppercase tracking-[0.15em] text-slate-500 font-semibold mt-1">{{ $statsLabels['sold'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="relative aspect-square rounded-3xl border border-white/10 bg-gradient-to-br from-white/[0.05] to-white/[0.01] backdrop-blur-sm overflow-hidden shadow-2xl shadow-violet-500/20">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(139,92,246,0.35),transparent_60%)]"></div>
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(34,211,238,0.25),transparent_60%)]"></div>
                        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:32px_32px]"></div>

                        <div class="relative flex h-full items-center justify-center">
                            @if(!empty($hero['image']))
                            <img src="{{ asset('storage/' . $hero['image']) }}" alt="Hero Image" class="h-full w-full object-cover">
                            @elseif($featuredProduct && $featuredProduct->primaryImage)
                            <img src="{{ asset('storage/' . $featuredProduct->primaryImage->image_path) }}" alt="{{ $featuredProduct->name }}" class="h-full w-full object-cover">
                            @else
                            <svg class="h-48 w-48 text-white/30 drop-shadow-[0_0_40px_rgba(139,92,246,0.5)]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" />
                            </svg>
                            @endif
                        </div>
                    </div>

                    @if(!empty($hero['image']) || $featuredProduct)
                    <a href="{{ $featuredProduct ? route('products.show', $featuredProduct->slug) : route('shop.index') }}" class="absolute -bottom-4 -left-4 rounded-2xl border border-white/10 bg-[#0f0d14]/95 backdrop-blur-xl p-4 shadow-2xl shadow-black/60 hover:border-cyan-400/40 transition group">
                        <div class="text-[10px] text-slate-500 font-bold uppercase tracking-[0.15em] flex items-center gap-1.5">
                            <span class="h-1 w-1 rounded-full bg-cyan-400 animate-pulse"></span>
                            {{ $hero['featured_label'] }}
                        </div>
                        @php
                        $displayName = !empty($hero['featured_name']) ? $hero['featured_name'] : ($featuredProduct->name ?? 'New Collection');
                        $displayPrice = !empty($hero['featured_price']) ? $hero['featured_price'] : ($featuredProduct ? 'Rs ' . number_format($featuredProduct->final_price) : null);
                        @endphp
                        <div class="text-sm font-bold text-white mt-1.5 group-hover:text-cyan-400 transition">{{ $displayName }}</div>
                        @if($displayPrice)
                        <div class="text-xs text-cyan-400 font-bold mt-1">{{ $displayPrice }}</div>
                        @endif
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CATEGORIES ===== --}}
    <section id="categories" class="py-20 border-t border-white/[0.04] scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="text-xs font-bold uppercase tracking-[0.25em] text-violet-400 mb-3">Collections</div>
                <h2 class="text-4xl font-black tracking-tight sm:text-5xl">Shop by Category</h2>
                <p class="mt-4 text-slate-400 max-w-2xl mx-auto">Find your next gem from our curated collections</p>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                @forelse($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.03] to-white/[0.01] p-6 transition-all duration-300 hover:border-violet-500/40 hover:from-white/[0.06] hover:to-white/[0.02] hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
                    <div class="absolute -top-16 -right-16 h-32 w-32 rounded-full bg-violet-500/25 blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500/20 to-cyan-500/20 border border-violet-500/20 text-violet-400 group-hover:from-violet-500/30 group-hover:to-cyan-500/30 transition-all duration-300 overflow-hidden">
                            @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
                            @elseif($category->icon)
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="{{ $category->icon }}" />
                            </svg>
                            @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            @endif
                        </div>
                        <div class="font-bold text-white text-[15px]">{{ $category->name }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $category->description }}</div>
                        <div class="mt-2 text-[10px] text-cyan-400 font-bold">{{ $category->products_count }} models</div>
                    </div>
                </a>
                @empty
                <div class="col-span-4 text-center text-slate-500 py-8">No categories yet.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== PRODUCTS (LATEST ARRIVALS) ===== --}}
    <section id="products" class="py-20 border-t border-white/[0.04] bg-gradient-to-b from-transparent via-violet-950/[0.08] to-transparent scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-cyan-400 mb-3">Fresh Stock</div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl">Latest Arrivals</h2>
                    <p class="mt-2 text-slate-400">Fresh additions to the collection</p>
                </div>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.02] px-4 py-2 text-sm font-semibold text-slate-300 hover:border-cyan-400/40 hover:text-cyan-400 hover:bg-white/[0.04] transition-all">
                    View All <span>→</span>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:gap-5 sm:grid-cols-4">
                @forelse($latestProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}"
                    class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] transition-all duration-300 hover:border-cyan-400/40 hover:-translate-y-1 hover:shadow-2xl hover:shadow-cyan-500/15"
                    onmouseenter="startImageHover({{ $product->id }})"
                    onmouseleave="stopImageHover({{ $product->id }})">
                    <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-violet-500/[0.08] via-fuchsia-500/[0.05] to-cyan-500/[0.08]">
                        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:24px_24px] opacity-60"></div>
                        <div class="relative flex h-full items-center justify-center">
                            @if($product->images->count() > 0)
                            @foreach($product->images->take(3) as $index => $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                alt="{{ $product->name }}"
                                class="product-img product-img-{{ $product->id }} absolute inset-0 h-full w-full object-cover transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }} group-hover:scale-105">
                            @endforeach
                            @else
                            <svg class="h-20 w-20 text-white/20 group-hover:text-white/30 group-hover:scale-110 transition-all duration-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" />
                            </svg>
                            @endif
                        </div>

                        <div class="absolute top-3 left-3 z-10">
                            @if($product->is_available)
                            @if($product->stock_quantity <= 3)
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-amber-500/30 backdrop-blur-sm">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Only {{ $product->stock_quantity }} Left
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-emerald-500/30 backdrop-blur-sm">
                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    In Stock
                                </span>
                                @endif
                                @else
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-red-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-red-500/30 backdrop-blur-sm">
                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    Sold Out
                                </span>
                                @endif
                        </div>

                        @if($product->has_discount)
                        <span class="absolute top-3 right-3 z-10 rounded-md bg-gradient-to-r from-red-500 to-red-600 px-2 py-1 text-[10px] font-black text-white shadow-lg shadow-red-500/40">
                            -{{ $product->discount_percentage }}%
                        </span>
                        @endif
                    </div>

                    <div class="p-4">
                        <div class="truncate font-bold text-sm text-white">{{ $product->name }}</div>
                        <div class="mt-1 text-[11px] text-slate-500 font-medium tracking-wide">
                            {{ $product->category->name ?? 'Uncategorized' }} · {{ $product->scale ?? '—' }} · {{ ucfirst($product->condition) }}
                        </div>

                        <div class="mt-2 flex items-center gap-1 text-[10px] font-semibold {{ $product->is_available ? 'text-slate-400' : 'text-red-400' }}">
                            @if($product->is_available)
                            <svg class="h-3 w-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Stock: <span class="text-white">{{ $product->stock_quantity }}</span> available</span>
                            @else
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            <span>Out of Stock</span>
                            @endif
                        </div>

                        @if($product->images->count() > 1)
                        <div class="mt-2 rounded-lg bg-gradient-to-r from-violet-500/20 to-cyan-500/20 border border-cyan-400/30 px-2 py-1.5 flex items-center justify-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-[10px] font-black text-cyan-400 uppercase tracking-wider">
                                See {{ $product->images->count() }} More Images
                            </span>
                        </div>
                        @endif

                        <div class="mt-3 pt-3 border-t border-white/[0.06] flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase tracking-widest text-slate-600 font-bold">Price</span>
                                <div class="text-lg font-black {{ $product->is_available ? 'text-cyan-400' : 'text-slate-600 line-through' }}">Rs {{ number_format($product->final_price) }}</div>
                            </div>
                            @if($product->is_available)
                            <span class="rounded-lg bg-cyan-500/10 border border-cyan-500/30 p-2 text-cyan-400 group-hover:bg-cyan-500 group-hover:text-white group-hover:border-cyan-500 transition-all duration-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                            @endif
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-4 text-center text-slate-500 py-8">No products yet.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== SPECIAL OFFERS ===== --}}
    @if(isset($activeOffers) && $activeOffers->count() > 0)
    <section id="offers" class="py-20 border-t border-white/[0.04] bg-gradient-to-b from-red-950/[0.08] via-transparent to-transparent relative overflow-hidden scroll-mt-20">
        <div class="absolute top-0 left-1/4 h-[400px] w-[400px] rounded-full bg-red-600/10 blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 h-[300px] w-[300px] rounded-full bg-amber-500/10 blur-[100px] pointer-events-none"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-red-400 mb-3 inline-flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75 animate-ping"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-red-400"></span>
                        </span>
                        Limited Time Deals
                    </div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl text-white">
                        Special <span class="text-red-400">Offers</span>
                    </h2>
                    <p class="mt-2 text-slate-400">Grab these exclusive deals before they're gone</p>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full bg-red-500/15 border border-red-500/40 px-4 py-2 text-xs font-bold text-red-300">
                    <span class="h-2 w-2 rounded-full bg-red-400 animate-pulse"></span>
                    {{ $activeOffers->count() }} Active {{ $activeOffers->count() == 1 ? 'Offer' : 'Offers' }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:gap-5 sm:grid-cols-4">
                @foreach($activeOffers as $offer)
                @php $accent = $offer->accent_color ?? 'red'; @endphp
                @foreach($offer->items as $item)
                @php $product = $item->product; @endphp
                @if($product)
                <a href="https://wa.me/{{ $store['whatsapp'] }}?text={{ urlencode('Hi! I want to order from "' . $offer->title . '": ' . $product->name . ' at Rs ' . number_format($item->offer_price)) }}"
                    target="_blank"
                    class="group relative overflow-hidden rounded-2xl border border-{{ $accent }}-500/25 bg-gradient-to-b from-white/[0.04] to-white/[0.01] transition-all duration-300 hover:border-{{ $accent }}-400/60 hover:-translate-y-1 hover:shadow-2xl hover:shadow-{{ $accent }}-500/25">

                    <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-{{ $accent }}-500/[0.10] via-fuchsia-500/[0.05] to-cyan-500/[0.08]">
                        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:24px_24px] opacity-60"></div>
                        <div class="relative flex h-full items-center justify-center">
                            @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                            <svg class="h-20 w-20 text-white/20 group-hover:text-white/30 group-hover:scale-110 transition-all duration-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" />
                            </svg>
                            @endif
                        </div>

                        @if($item->discount_percentage > 0)
                        <span class="absolute top-3 left-3 rounded-md bg-gradient-to-r from-red-500 to-pink-500 px-2.5 py-1 text-[11px] font-black text-white shadow-lg shadow-red-500/50">
                            🔥 -{{ $item->discount_percentage }}%
                        </span>
                        @endif

                        <span class="absolute top-3 right-3 rounded-md bg-gradient-to-r from-{{ $accent }}-500 to-amber-500 px-2 py-1 text-[10px] font-black text-white uppercase tracking-wider shadow-lg shadow-{{ $accent }}-500/40 max-w-[70%] truncate">
                            {{ $offer->badge_text ?: $offer->title }}
                        </span>
                    </div>

                    <div class="p-4">
                        <div class="truncate font-bold text-sm text-white">
                            {{ $product->name }}
                        </div>

                        <div class="mt-1 text-[11px] font-medium tracking-wide flex items-center gap-1.5 flex-wrap">
                            <span class="text-{{ $accent }}-400 font-semibold">{{ $product->category->name ?? 'Uncategorized' }}</span>
                            <span class="text-slate-600">·</span>
                            <span class="text-slate-400">{{ $product->sku }}</span>
                        </div>

                        <div class="mt-3">
                            @if($item->original_price > $item->offer_price)
                            <div class="text-[11px] text-slate-500 line-through mb-0.5">
                                Rs {{ number_format($item->original_price) }}
                            </div>
                            @endif

                            <div class="flex items-baseline gap-2 flex-wrap">
                                <span class="text-2xl font-black text-{{ $accent }}-400 drop-shadow-[0_2px_4px_rgba(0,0,0,0.5)]">
                                    Rs {{ number_format($item->offer_price) }}
                                </span>

                                @if($item->original_price > $item->offer_price)
                                <span class="text-[10px] font-bold text-emerald-300 bg-emerald-500/20 border border-emerald-500/40 px-1.5 py-0.5 rounded">
                                    Save {{ number_format($item->savings) }}
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-gradient-to-r from-emerald-500 to-green-600 px-3 py-2 text-xs font-black text-white shadow-lg shadow-emerald-500/30 group-hover:from-emerald-400 group-hover:to-green-500 transition-all">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347" />
                            </svg>
                            Order Now
                        </div>
                    </div>
                </a>
                @endif
                @endforeach
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===== SOLD GALLERY ===== --}}
    @if(isset($soldOfferItems) && $soldOfferItems->count() > 0)
    <section id="gallery" class="py-20 border-t border-white/[0.04] bg-gradient-to-b from-transparent via-slate-950/20 to-transparent scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-slate-400 mb-3 inline-flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                        Previously Sold
                    </div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl text-white">
                        Sold <span class="text-slate-400">Gallery</span>
                    </h2>
                    <p class="mt-2 text-slate-400">Recently sold — these gems found new homes</p>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-500/15 border border-slate-500/30 px-4 py-2 text-xs font-bold text-slate-300">
                    {{ $soldOfferItems->count() }} Sold {{ $soldOfferItems->count() == 1 ? 'Item' : 'Items' }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:gap-5 sm:grid-cols-4">
                @foreach($soldOfferItems as $item)
                @php
                $product = $item->product;
                $offer = $item->offer;
                @endphp
                @if($product)
                <div class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.03] to-white/[0.01] transition-all duration-300 hover:border-slate-500/30">
                    <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-slate-500/[0.08] to-slate-700/[0.08]">
                        @if($product->primaryImage)
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover grayscale-[40%] group-hover:grayscale-0 transition-all duration-500">
                        @else
                        <div class="flex h-full items-center justify-center">
                            <svg class="h-20 w-20 text-white/20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" />
                            </svg>
                        </div>
                        @endif

                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <span class="rotate-[-15deg] rounded-lg bg-gradient-to-r from-red-500 to-red-600 px-4 py-1.5 text-sm font-black text-white uppercase tracking-[0.2em] shadow-2xl shadow-red-500/50 border-2 border-white/20">
                                SOLD
                            </span>
                        </div>

                        <span class="absolute top-3 right-3 rounded-md bg-slate-800/90 backdrop-blur px-2 py-1 text-[9px] font-bold text-slate-300">
                            {{ $item->sold_at?->format('d M') }}
                        </span>
                    </div>

                    <div class="p-4">
                        <div class="truncate font-bold text-sm text-white">
                            {{ $product->name }}
                        </div>
                        <div class="mt-1 text-[11px] text-slate-500 font-medium tracking-wide">
                            {{ $product->category->name ?? 'Uncategorized' }} · {{ $product->sku }}
                        </div>

                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-lg font-black text-slate-400 line-through">
                                Rs {{ number_format($item->offer_price) }}
                            </span>
                        </div>

                        @if($offer)
                        <div class="mt-2 text-[10px] text-slate-500 font-medium">
                            from <span class="text-slate-400 font-semibold">{{ $offer->title }}</span>
                        </div>
                        @endif

                        <div class="mt-3 w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-700/30 border border-slate-600/30 px-3 py-2 text-[11px] font-bold text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Sold Out
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===== CUSTOMER REVIEWS ===== --}}
    @if(isset($featuredReviews) && $featuredReviews->count() > 0)
    <section id="reviews" class="py-20 border-t border-white/[0.04] scroll-mt-20 relative overflow-hidden">
        <div class="absolute top-0 right-1/4 h-[300px] w-[300px] rounded-full bg-amber-500/10 blur-[120px] pointer-events-none"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400 mb-3 inline-flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Customer Love
                    </div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl text-white">
                        What <span class="text-amber-400">Collectors</span> Say
                    </h2>
                    <p class="mt-2 text-slate-400">Real reviews from real customers</p>
                </div>
                <div class="flex items-center gap-3 rounded-2xl border border-amber-500/30 bg-amber-500/[0.08] px-5 py-3">
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <=round($reviewStats['avg_rating']))
                            <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            @else
                            <svg class="h-5 w-5 text-slate-700" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endif
                            @endfor
                    </div>
                    <div class="border-l border-amber-500/30 pl-3">
                        <div class="text-lg font-black text-amber-400 leading-none">{{ $reviewStats['avg_rating'] }}</div>
                        <div class="text-[10px] text-slate-400">{{ $reviewStats['total'] }}+ reviews</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($featuredReviews as $review)
                <div class="group rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6 hover:border-amber-500/30 hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-center gap-0.5 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                    </div>

                    <p class="text-sm text-slate-300 leading-relaxed line-clamp-5">"{{ $review->message }}"</p>

                    <div class="mt-5 pt-4 border-t border-white/[0.06] flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-500 to-orange-500 text-white font-bold text-sm">
                            {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-white">{{ $review->customer_name }}</div>
                            @if($review->customer_city)
                            <div class="text-[10px] text-slate-500">📍 {{ $review->customer_city }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-amber-500/30 bg-amber-500/10 px-6 py-3 text-sm font-bold text-amber-400 hover:bg-amber-500/20 transition-all">
                    ⭐ Bought from us? Share your review →
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- ===== BLOG / NEWS SECTION (Reviews ke baad, About se pehle) ===== --}}
    @if(isset($latestPosts) && $latestPosts->count() > 0)
    <section id="blog" class="py-20 border-t border-white/[0.04] relative overflow-hidden scroll-mt-20">
        <div class="absolute top-0 left-1/3 h-[400px] w-[400px] rounded-full bg-blue-500/10 blur-[120px] pointer-events-none"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-blue-400 mb-3 inline-flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-blue-400 animate-pulse"></span>
                        From the Blog
                    </div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl text-white">
                        Latest <span class="text-blue-400">Articles</span>
                    </h2>
                    <p class="mt-2 text-slate-400">Tips, guides and stories for collectors</p>
                </div>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-blue-500/30 bg-blue-500/[0.08] px-4 py-2 text-sm font-semibold text-blue-400 hover:bg-blue-500/[0.15] hover:border-blue-500/50 transition-all">
                    View All Posts <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($latestPosts as $post)
                <a href="{{ route('blog.show', $post->slug) }}"
                    class="group rounded-2xl overflow-hidden border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] hover:border-blue-400/50 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-500/15 transition-all duration-300">

                    {{-- Cover --}}
                    <div class="aspect-video bg-black/30 overflow-hidden">
                        @if(!empty($post->cover_image))
                        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-blue-500/[0.08] to-violet-500/[0.08]">
                            <svg class="h-14 w-14 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        @endif
                    </div>

                    {{-- Body --}}
                    <div class="p-5">
                        @php
                            $tags = is_array($post->tags_array ?? null) ? $post->tags_array : [];
                        @endphp
                        @if(count($tags) > 0)
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            @foreach(array_slice($tags, 0, 2) as $tag)
                            <span class="text-[10px] font-bold text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded">#{{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif

                        <h3 class="text-base font-bold text-white line-clamp-2 group-hover:text-blue-300 transition">
                            {{ $post->title }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500 line-clamp-2">
                            {{ $post->excerpt ?: Str::limit(strip_tags($post->content ?? ''), 100) }}
                        </p>

                        <div class="mt-4 pt-4 border-t border-white/[0.06] flex items-center justify-between text-[11px] text-slate-500">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ optional($post->published_at)->format('d M Y') ?? optional($post->created_at)->format('d M Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $post->reading_time ?? 3 }} min
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===== ABOUT ===== --}}
    <section id="about" class="py-20 border-t border-white/[0.04] scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-violet-400 mb-3">About Us</div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl mb-6">{{ $about['title'] }}</h2>
                    <p class="text-slate-400 mb-4 leading-relaxed">{{ $about['text_1'] }}</p>
                    <p class="text-slate-400 mb-8 leading-relaxed">{{ $about['text_2'] }}</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#contact" class="rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-violet-500/40 hover:from-violet-500 hover:to-cyan-400 transition-all">{{ $about['btn_contact'] }}</a>
                        <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.02] px-6 py-3.5 font-semibold text-white hover:bg-white/[0.06] transition-all">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            {{ $about['btn_whatsapp'] }}
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                    [$about['badge_1_title'], $about['badge_1_label']],
                    [$about['badge_2_title'], $about['badge_2_label']],
                    [$about['badge_3_title'], $about['badge_3_label']],
                    [$about['badge_4_title'], $about['badge_4_label']],
                    ] as $badge)
                    <div class="group rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-6 text-center transition-all duration-300 hover:border-violet-500/40 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
                        <div class="text-3xl font-black bg-gradient-to-r from-violet-400 to-cyan-400 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">{{ $badge[0] }}</div>
                        <div class="mt-2 text-[11px] text-slate-500 font-semibold uppercase tracking-[0.1em]">{{ $badge[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section id="contact" class="py-20 scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-violet-600/15 via-[#0f0d14] to-cyan-500/15 p-12 sm:p-16 text-center shadow-2xl shadow-violet-500/10">
                <div class="absolute -top-32 -right-32 h-64 w-64 rounded-full bg-violet-500/25 blur-[80px]"></div>
                <div class="absolute -bottom-32 -left-32 h-64 w-64 rounded-full bg-cyan-500/25 blur-[80px]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:32px_32px] opacity-40"></div>
                <div class="relative">
                    <div class="inline-flex items-center gap-2 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.15em] text-cyan-300 mb-4">{{ $cta['badge'] }}</div>
                    <h2 class="text-4xl font-black tracking-tight sm:text-5xl mb-4">{{ $cta['title'] }}</h2>
                    <p class="text-slate-400 mb-8 max-w-2xl mx-auto">{{ $cta['subtitle'] }}</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-emerald-500/30 hover:from-emerald-400 hover:to-emerald-500 transition-all">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            {{ $cta['btn_whatsapp'] }}
                        </a>
                        <a href="mailto:{{ $store['email'] }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.02] px-6 py-3.5 font-semibold text-white hover:bg-white/[0.06] transition-all">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $cta['btn_email'] }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-white/[0.06] bg-[#050409] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-cyan-400 shadow-lg shadow-violet-500/30">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" />
                            </svg>
                        </div>
                        <span class="text-base font-bold">DIECAST<span class="text-violet-400">·</span>COLLECTORS</span>
                    </div>
                    <p class="text-sm text-slate-500 max-w-md leading-relaxed">{{ $footer['description'] }}</p>
                </div>
                <div>
                    <div class="font-bold text-white mb-4 text-[11px] uppercase tracking-[0.15em]">{{ $footer['shop_heading'] }}</div>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li><a href="#categories" class="hover:text-violet-400 transition">{{ $footer['link_1'] }}</a></li>
                        <li><a href="{{ route('shop.index') }}" class="hover:text-violet-400 transition">{{ $footer['link_2'] }}</a></li>
                        <li><a href="#offers" class="hover:text-red-400 transition">🔥 Offers</a></li>
                        <li><a href="#gallery" class="hover:text-slate-300 transition">Gallery</a></li>
                        <li><a href="#reviews" class="hover:text-amber-400 transition">⭐ Reviews</a></li>
                        <li><a href="#blog" class="hover:text-blue-400 transition">📝 Blog</a></li>
                    </ul>
                </div>
                <div>
                    <div class="font-bold text-white mb-4 text-[11px] uppercase tracking-[0.15em]">{{ $footer['contact_heading'] }}</div>
                    <ul class="space-y-2.5 text-sm text-slate-500">
                        <li class="flex items-center gap-2">{{ $store['phone'] }}</li>
                        <li class="flex items-center gap-2">{{ $store['email'] }}</li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-white/[0.06] pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-600">
                <div>© {{ date('Y') }} {{ $footer['copyright'] }}</div>
            </div>
        </div>
    </footer>

    {{-- WhatsApp Float --}}
    <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-2xl shadow-emerald-500/50 transition-all duration-300 hover:scale-110">
        <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347" />
        </svg>
    </a>

    <script>
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
        document.querySelectorAll('#mobileMenu a').forEach(function(link) {
            link.addEventListener('click', function() {
                document.getElementById('mobileMenu').classList.add('hidden');
            });
        });
    </script>

    <script>
        (function() {
            'use strict';
            const NAV_OFFSET = 80;
            const DURATION = 900;
            const EASING = t => t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

            function smoothScrollTo(targetY) {
                const startY = window.pageYOffset;
                const distance = targetY - startY;
                const startTime = performance.now();

                function scroll(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / DURATION, 1);
                    const eased = EASING(progress);
                    window.scrollTo(0, startY + distance * eased);
                    if (progress < 1) {
                        requestAnimationFrame(scroll);
                    }
                }

                requestAnimationFrame(scroll);
            }

            function handleLinkClick(event) {
                const link = event.currentTarget;
                const href = link.getAttribute('href');

                if (!href || !href.startsWith('#') || href === '#') return;

                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);
                if (!targetElement) return;

                event.preventDefault();

                const elementTop = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const targetY = elementTop - NAV_OFFSET;

                smoothScrollTo(Math.max(0, targetY));
                history.pushState(null, '', href);

                const mobileMenu = document.getElementById('mobileMenu');
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            }

            function initSmoothScroll() {
                document.querySelectorAll('a[href^="#"]').forEach(function(link) {
                    link.addEventListener('click', handleLinkClick);
                });

                window.addEventListener('popstate', function() {
                    const hash = window.location.hash;
                    if (hash && hash.length > 1) {
                        const target = document.querySelector(hash);
                        if (target) {
                            const elementTop = target.getBoundingClientRect().top + window.pageYOffset;
                            const targetY = elementTop - NAV_OFFSET;
                            smoothScrollTo(Math.max(0, targetY));
                        }
                    }
                });

                if (window.location.hash && window.location.hash.length > 1) {
                    setTimeout(function() {
                        const target = document.querySelector(window.location.hash);
                        if (target) {
                            const elementTop = target.getBoundingClientRect().top + window.pageYOffset;
                            const targetY = elementTop - NAV_OFFSET;
                            smoothScrollTo(Math.max(0, targetY));
                        }
                    }, 100);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSmoothScroll);
            } else {
                initSmoothScroll();
            }
        })();
    </script>
</body>

</html>