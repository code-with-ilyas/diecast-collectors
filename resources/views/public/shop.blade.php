<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop — {{ config('app.name', 'Diecast Collectors By Faizan') }}</title>
    <meta name="description" content="Browse all Hot Wheels & Diecast models in Pakistan.">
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
                    <a href="{{ route('home') }}#categories" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition">Categories</a>
                    <a href="{{ route('shop.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-white bg-white/[0.06] transition">Shop</a>
                    <a href="{{ route('home') }}#about" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition">About</a>
                    <a href="{{ route('home') }}#contact" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04] transition">Contact</a>
                </div>

                <div class="flex items-center gap-2">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition-all">
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition-all">
                        <span class="hidden sm:inline">Login</span>
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- SHOP HEADER --}}
    <section class="relative overflow-hidden border-b border-white/[0.04] py-12 sm:py-16">
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 right-0 h-[400px] w-[400px] rounded-full bg-violet-600/15 blur-[120px]"></div>
            <div class="absolute bottom-0 left-0 h-[300px] w-[300px] rounded-full bg-cyan-500/10 blur-[100px]"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:64px_64px] opacity-30"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="text-xs font-bold uppercase tracking-[0.25em] text-violet-400 mb-3">Browse Collection</div>
                <h1 class="text-4xl sm:text-5xl font-black tracking-tight mb-4">All Diecast Models</h1>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    {{ $totalProducts }} models total · {{ $availableCount }} available now
                </p>
            </div>
        </div>
    </section>

    {{-- SHOP CONTENT --}}
    <section class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ACTIVE FILTER CHIPS --}}
            @if($activeFiltersCount > 0)
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Active:</span>

                @if(request('search'))
                <a href="{{ route('shop.index', request()->except('search')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-violet-500/20 border border-violet-500/30 px-2.5 py-1 text-xs font-semibold text-violet-300 hover:bg-violet-500/30 transition">
                    "{{ Str::limit(request('search'), 20) }}"
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('category'))
                    @php $selectedCat = $categories->firstWhere('slug', request('category')) @endphp
                    @if($selectedCat)
                    <a href="{{ route('shop.index', request()->except('category')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-violet-500/20 border border-violet-500/30 px-2.5 py-1 text-xs font-semibold text-violet-300 hover:bg-violet-500/30 transition">
                        {{ $selectedCat->name }}
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endif
                @endif

                @if(request('brand'))
                @php $selectedBrand = $brands->firstWhere('slug', request('brand')) ?? $brands->firstWhere('name', request('brand')) @endphp
                <a href="{{ route('shop.index', request()->except('brand')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-cyan-500/20 border border-cyan-500/30 px-2.5 py-1 text-xs font-semibold text-cyan-300 hover:bg-cyan-500/30 transition">
                    🏷️ {{ $selectedBrand->name ?? request('brand') }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('scale'))
                <a href="{{ route('shop.index', request()->except('scale')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500/20 border border-amber-500/30 px-2.5 py-1 text-xs font-semibold text-amber-300 hover:bg-amber-500/30 transition">
                    📏 {{ request('scale') }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('condition'))
                <a href="{{ route('shop.index', request()->except('condition')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500/20 border border-emerald-500/30 px-2.5 py-1 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/30 transition">
                    {{ ucfirst(request('condition')) }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('status'))
                <a href="{{ route('shop.index', request()->except('status')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-500/20 border border-slate-500/30 px-2.5 py-1 text-xs font-semibold text-slate-300 hover:bg-slate-500/30 transition">
                    {{ ucfirst(request('status')) }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('min_price') || request('max_price'))
                <a href="{{ route('shop.index', request()->except(['min_price', 'max_price'])) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-red-500/20 border border-red-500/30 px-2.5 py-1 text-xs font-semibold text-red-300 hover:bg-red-500/30 transition">
                    💰 Rs {{ request('min_price') ?? '0' }} – {{ request('max_price') ?? '∞' }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('featured'))
                <a href="{{ route('shop.index', request()->except('featured')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-yellow-500/20 border border-yellow-500/30 px-2.5 py-1 text-xs font-semibold text-yellow-300 hover:bg-yellow-500/30 transition">
                    ⭐ Featured
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                @if(request('on_offer'))
                <a href="{{ route('shop.index', request()->except('on_offer')) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-pink-500/20 border border-pink-500/30 px-2.5 py-1 text-xs font-semibold text-pink-300 hover:bg-pink-500/30 transition">
                    🔥 On Offer
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
                @endif

                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-red-500/10 border border-red-500/20 px-2.5 py-1 text-xs font-semibold text-red-400 hover:bg-red-500/20 transition ml-1">
                    Clear All
                </a>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                {{-- LEFT SIDEBAR — Filters --}}
                <aside class="lg:col-span-1">
                    <div class="sticky top-24 space-y-4">
                        {{-- Search --}}
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <form method="GET" action="{{ route('shop.index') }}">
                                @foreach(request()->except(['search', 'page']) as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach

                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Search</label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, SKU, brand..."
                                        class="block w-full pl-9 pr-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                            </form>
                        </div>

                        {{-- Categories --}}
                        @if($categories->count() > 0)
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Categories</div>
                            <div class="space-y-1 max-h-64 overflow-y-auto">
                                <a href="{{ route('shop.index', request()->except('category')) }}"
                                    class="flex items-center justify-between rounded-lg px-3 py-2 text-sm {{ !request('category') ? 'bg-violet-500/20 text-violet-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span>All Categories</span>
                                    <span class="text-xs">{{ $totalProducts }}</span>
                                </a>
                                @foreach($categories as $cat)
                                <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}"
                                    class="flex items-center justify-between rounded-lg px-3 py-2 text-sm {{ request('category') === $cat->slug ? 'bg-violet-500/20 text-violet-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="truncate">{{ $cat->name }}</span>
                                    <span class="text-xs">{{ $cat->products_count }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- ✅ BRAND Filter --}}
                        @if($brands->count() > 0)
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Brand</div>
                            <div class="space-y-1 max-h-48 overflow-y-auto">
                                @foreach($brands as $brand)
                                <a href="{{ route('shop.index', array_merge(request()->except('brand', 'page'), ['brand' => request('brand') === $brand->slug ? null : $brand->slug])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('brand') === $brand->slug ? 'bg-cyan-500/20 text-cyan-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="h-2 w-2 rounded-full {{ request('brand') === $brand->slug ? 'bg-cyan-400' : 'bg-slate-600' }}"></span>
                                    <span class="flex-1">{{ $brand->name }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $brand->products_count }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- ✅ SCALE Filter --}}
                        @if($scales->count() > 0)
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Scale</div>
                            <div class="space-y-1">
                                @foreach($scales as $scale)
                                <a href="{{ route('shop.index', array_merge(request()->except('scale', 'page'), ['scale' => request('scale') === $scale ? null : $scale])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('scale') === $scale ? 'bg-amber-500/20 text-amber-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="h-2 w-2 rounded-full {{ request('scale') === $scale ? 'bg-amber-400' : 'bg-slate-600' }}"></span>
                                    {{ $scale }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Condition --}}
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Condition</div>
                            <div class="space-y-1">
                                @foreach(\App\Models\Product::CONDITIONS as $value => $label)
                                <a href="{{ route('shop.index', array_merge(request()->except('condition', 'page'), ['condition' => request('condition') === $value ? null : $value])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('condition') === $value ? 'bg-emerald-500/20 text-emerald-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="h-2 w-2 rounded-full {{ request('condition') === $value ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                                    {{ $label }}
                                </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Availability</div>
                            <div class="space-y-1">
                                <a href="{{ route('shop.index', array_merge(request()->except('status', 'page'), ['status' => request('status') === 'available' ? null : 'available'])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('status') === 'available' ? 'bg-emerald-500/20 text-emerald-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="h-2 w-2 rounded-full {{ request('status') === 'available' ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                                    Available
                                </a>
                                <a href="{{ route('shop.index', array_merge(request()->except('status', 'page'), ['status' => request('status') === 'sold' ? null : 'sold'])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('status') === 'sold' ? 'bg-red-500/20 text-red-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="h-2 w-2 rounded-full {{ request('status') === 'sold' ? 'bg-red-400' : 'bg-slate-600' }}"></span>
                                    Sold
                                </a>
                            </div>
                        </div>

                        {{-- ✅ PRICE RANGE Filter --}}
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Price Range (Rs)</div>
                            <form method="GET" action="{{ route('shop.index') }}">
                                @foreach(request()->except(['min_price', 'max_price', 'page']) as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <div class="space-y-2">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" min="0"
                                        class="block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" min="0"
                                        class="block w-full px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-red-600 to-pink-500 px-3 py-2 text-xs font-bold text-white hover:from-red-500 hover:to-pink-400 transition">
                                        Apply Price
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- ✅ FEATURED Filter --}}
                        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Special</div>
                            <div class="space-y-1">
                                <a href="{{ route('shop.index', array_merge(request()->except('featured', 'page'), ['featured' => request('featured') ? null : '1'])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('featured') ? 'bg-yellow-500/20 text-yellow-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="text-yellow-400">⭐</span>
                                    Featured Only
                                </a>
                                <a href="{{ route('shop.index', array_merge(request()->except('on_offer', 'page'), ['on_offer' => request('on_offer') ? null : '1'])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('on_offer') ? 'bg-pink-500/20 text-pink-400 font-semibold' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition">
                                    <span class="text-pink-400">🔥</span>
                                    On Offer Only
                                </a>
                                <a href="{{ route('shop.index', array_merge(request()->except('in_stock', 'page'), ['in_stock' => request('in_stock') === '0' ? null : '0'])) }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm {{ request('in_stock') === '0' ? 'bg-slate-500/20 text-slate-400 font-semibold' : 'text-emerald-400 hover:bg-white/[0.04]' }} transition">
                                    <span>{{ request('in_stock') === '0' ? '📦' : '✓' }}</span>
                                    {{ request('in_stock') === '0' ? 'Show Out of Stock' : 'In Stock Only' }}
                                </a>
                            </div>
                        </div>

                        @if($activeFiltersCount > 0)
                        <a href="{{ route('shop.index') }}" class="block rounded-lg border border-red-500/20 bg-red-500/5 px-4 py-2 text-sm font-medium text-red-400 hover:bg-red-500/10 transition text-center">
                            <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Clear All Filters ({{ $activeFiltersCount }})
                        </a>
                        @endif
                    </div>
                </aside>

                {{-- RIGHT — Products Grid --}}
                <div class="lg:col-span-3">
                    {{-- Top bar: results + sort + per page --}}
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <div class="text-sm text-slate-400">
                            Showing <span class="text-white font-semibold">{{ $products->firstItem() ?? 0 }}</span>–<span class="text-white font-semibold">{{ $products->lastItem() ?? 0 }}</span> of <span class="text-white font-semibold">{{ $products->total() }}</span>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            {{-- Per Page --}}
                            <form method="GET" action="{{ route('shop.index') }}" class="inline">
                                @foreach(request()->except('per_page') as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <select name="per_page" onchange="this.form.submit()"
                                    class="rounded-lg bg-[#0f0d14] border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-violet-500/50">
                                    @foreach([12, 24, 48, 100] as $count)
                                    <option value="{{ $count }}" {{ $perPage == $count ? 'selected' : '' }}>{{ $count }} per page</option>
                                    @endforeach
                                </select>
                            </form>

                            {{-- Sort --}}
                            <form method="GET" action="{{ route('shop.index') }}" class="inline">
                                @foreach(request()->except('sort') as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <select name="sort" onchange="this.form.submit()"
                                    class="rounded-lg bg-[#0f0d14] border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-violet-500/50">
                                    <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Latest</option>
                                    <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price: Low → High</option>
                                    <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price: High → Low</option>
                                    <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Name: A → Z</option>
                                    <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Name: Z → A</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    {{-- Products --}}
                    @if($products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-5">
                        @foreach($products as $product)
                        <a href="{{ route('products.show', $product->slug) }}" class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] transition-all duration-300 hover:border-cyan-400/40 hover:-translate-y-1 hover:shadow-2xl hover:shadow-cyan-500/15">
                            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-violet-500/[0.08] via-fuchsia-500/[0.05] to-cyan-500/[0.08]">
                                <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:24px_24px] opacity-60"></div>
                                <div class="relative flex h-full items-center justify-center">
                                    @if($product->primaryImage)
                                    <img src="{{ $product->primaryImage->thumbnail_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                    <svg class="h-20 w-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                    @endif
                                </div>

                                <div class="absolute top-3 left-3">
                                    @if($product->is_available)
                                        @if($product->stock_quantity <= 3)
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-amber-500/30 backdrop-blur-sm">
                                            Only {{ $product->stock_quantity }} Left
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-emerald-500/30 backdrop-blur-sm">
                                            In Stock
                                        </span>
                                        @endif
                                    @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-red-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-lg shadow-red-500/30 backdrop-blur-sm">
                                        Sold Out
                                    </span>
                                    @endif
                                </div>

                                @if($product->has_discount)
                                <span class="absolute top-3 right-3 rounded-md bg-gradient-to-r from-red-500 to-red-600 px-2 py-1 text-[10px] font-black text-white shadow-lg shadow-red-500/40">
                                    -{{ $product->discount_percentage }}%
                                </span>
                                @endif
                            </div>

                            <div class="p-3 sm:p-4">
                                <div class="truncate font-bold text-sm text-white">{{ $product->name }}</div>
                                <div class="mt-1 text-[11px] text-slate-500 font-medium">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                    @if($product->brand) · {{ $product->brand->name }} @endif
                                    @if($product->scale) · {{ $product->scale }} @endif
                                </div>

                                <div class="mt-2 flex items-center gap-1 text-[10px] font-semibold {{ $product->is_available ? 'text-slate-400' : 'text-red-400' }}">
                                    @if($product->is_available)
                                    <span>Stock: <span class="text-white">{{ $product->stock_quantity }}</span> available</span>
                                    @else
                                    <span>Out of Stock</span>
                                    @endif
                                </div>

                                <div class="mt-2 pt-2 border-t border-white/[0.06] flex items-center justify-between">
                                    <div class="text-base font-black {{ $product->is_available ? 'text-cyan-400' : 'text-slate-600 line-through' }}">
                                        Rs {{ number_format($product->final_price) }}
                                    </div>
                                    @if($product->has_discount)
                                    <div class="text-[10px] text-slate-600 line-through">Rs {{ number_format($product->selling_price) }}</div>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                    @else
                    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-12 text-center">
                        <svg class="h-16 w-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <h3 class="text-lg font-bold text-white mb-2">No products found</h3>
                        <p class="text-slate-500 mb-6">Try changing filters or search terms</p>
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-violet-500 hover:to-cyan-400 transition">
                            Clear All Filters
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- WhatsApp Float --}}
    <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-2xl shadow-emerald-500/50 transition-all duration-300 hover:scale-110">
        <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
    </a>

</body>

</html>