@extends('layouts.public')

@section('title', 'Shop — ' . $storeName)
@section('meta_description', 'Tamam diecast models dekhen — brand, scale, condition aur price ke hisaab se filter karen. Order seedha WhatsApp par.')

@section('content')

    @php
        // Filter chip link banane ka helper — maujooda filters mehfooz rehte hain
        $chipUrl = function (array $changes) {
            $params = array_merge(request()->except('page'), $changes);
            $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
            return route('shop.index', $params);
        };
        $chipBase = 'inline-flex items-center gap-1 rounded-full border-2 px-3.5 py-1.5 text-sm font-semibold transition';
        $chipOn = 'border-neutral-900 bg-neutral-900 text-white';
        $chipOff = 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900 hover:text-neutral-900';

        $priceRanges = [
            'under_1000' => ['label' => 'Under Rs 1,000', 'min' => null, 'max' => 1000],
            '1000_3000' => ['label' => 'Rs 1,000–3,000', 'min' => 1000, 'max' => 3000],
            '3000_plus' => ['label' => 'Rs 3,000+', 'min' => 3000, 'max' => null],
        ];
        $activePriceRange = null;
        foreach ($priceRanges as $key => $range) {
            $minMatch = (string) ($range['min'] ?? '') === (string) (request('min_price') ?? '');
            $maxMatch = (string) ($range['max'] ?? '') === (string) (request('max_price') ?? '');
            if ($minMatch && $maxMatch && (request('min_price') || request('max_price'))) {
                $activePriceRange = $key;
            }
        }
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        {{-- ===== HEADING ===== --}}
        <h1 class="text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl">Find Your Dream Diecast</h1>
        <p class="mt-2 max-w-2xl text-neutral-500">Filter se apni car jaldi dhunden — brand, scale, condition aur price ke hisaab se. {{ $totalProducts }} models total · {{ $availableCount }} available now.</p>

        {{-- ===== SEARCH ===== --}}
        <form method="GET" action="{{ route('shop.index') }}" class="mt-6">
            @foreach(request()->except(['search', 'page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, brand ya code..."
                       class="w-full rounded-2xl border-2 border-neutral-200 bg-white py-3.5 pl-12 pr-24 text-base text-neutral-900 placeholder-neutral-400 shadow-sm focus:border-red-500 focus:outline-none">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-neutral-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-red-600">Search</button>
            </div>
        </form>

        {{-- ===== FILTERS (Design C: upar, chips) ===== --}}
        <div class="mt-4 rounded-2xl border border-neutral-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-extrabold text-neutral-900">Filters</h2>
                @if($activeFiltersCount > 0)
                    <a href="{{ route('shop.index') }}" class="text-xs font-bold text-red-600 hover:text-red-700">Clear All ({{ $activeFiltersCount }})</a>
                @endif
            </div>

            {{-- Brand --}}
            @if($brands->count() > 0)
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Brand</span>
                <a href="{{ $chipUrl(['brand' => null]) }}" class="{{ $chipBase }} {{ ! request('brand') ? $chipOn : $chipOff }}">All Brands</a>
                @foreach($brands as $brand)
                    <a href="{{ $chipUrl(['brand' => request('brand') === $brand->slug ? null : $brand->slug]) }}"
                       class="{{ $chipBase }} {{ request('brand') === $brand->slug || request('brand') === $brand->name ? $chipOn : $chipOff }}">
                        {{ $brand->name }} <span class="text-[11px] opacity-60">{{ $brand->products_count }}</span>
                    </a>
                @endforeach
            </div>
            @endif

            {{-- Category --}}
            @if($categories->count() > 0)
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Category</span>
                <a href="{{ $chipUrl(['category' => null]) }}" class="{{ $chipBase }} {{ ! request('category') ? $chipOn : $chipOff }}">All</a>
                @foreach($categories as $cat)
                    <a href="{{ $chipUrl(['category' => request('category') === $cat->slug ? null : $cat->slug]) }}"
                       class="{{ $chipBase }} {{ request('category') === $cat->slug ? $chipOn : $chipOff }}">
                        {{ $cat->name }} <span class="text-[11px] opacity-60">{{ $cat->products_count }}</span>
                    </a>
                @endforeach
            </div>
            @endif

            {{-- Scale --}}
            @if($scales->count() > 0)
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Scale</span>
                <a href="{{ $chipUrl(['scale' => null]) }}" class="{{ $chipBase }} {{ ! request('scale') ? $chipOn : $chipOff }}">All</a>
                @foreach($scales as $scale)
                    <a href="{{ $chipUrl(['scale' => request('scale') === $scale ? null : $scale]) }}"
                       class="{{ $chipBase }} {{ request('scale') === $scale ? $chipOn : $chipOff }}">{{ $scale }}</a>
                @endforeach
            </div>
            @endif

            {{-- Condition --}}
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Condition</span>
                <a href="{{ $chipUrl(['condition' => null]) }}" class="{{ $chipBase }} {{ ! request('condition') ? $chipOn : $chipOff }}">All</a>
                @foreach(\App\Models\Product::CONDITIONS as $value => $label)
                    <a href="{{ $chipUrl(['condition' => request('condition') === $value ? null : $value]) }}"
                       class="{{ $chipBase }} {{ request('condition') === $value ? $chipOn : $chipOff }}">{{ $label }}</a>
                @endforeach
            </div>

            {{-- Price --}}
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Price</span>
                <a href="{{ $chipUrl(['min_price' => null, 'max_price' => null]) }}" class="{{ $chipBase }} {{ ! request('min_price') && ! request('max_price') ? $chipOn : $chipOff }}">All Prices</a>
                @foreach($priceRanges as $key => $range)
                    <a href="{{ $chipUrl(['min_price' => $activePriceRange === $key ? null : $range['min'], 'max_price' => $activePriceRange === $key ? null : $range['max']]) }}"
                       class="{{ $chipBase }} {{ $activePriceRange === $key ? $chipOn : $chipOff }}">{{ $range['label'] }}</a>
                @endforeach

                <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-1.5">
                    @foreach(request()->except(['min_price', 'max_price', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" min="0"
                           class="w-20 rounded-full border-2 border-neutral-200 px-3 py-1.5 text-sm focus:border-red-500 focus:outline-none">
                    <span class="text-neutral-400">–</span>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" min="0"
                           class="w-20 rounded-full border-2 border-neutral-200 px-3 py-1.5 text-sm focus:border-red-500 focus:outline-none">
                    <button type="submit" class="rounded-full bg-red-600 px-3.5 py-1.5 text-sm font-bold text-white transition hover:bg-red-700">Apply</button>
                </form>
            </div>

            {{-- Availability + Special --}}
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="w-20 shrink-0 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Status</span>
                <a href="{{ $chipUrl(['status' => null, 'in_stock' => null]) }}" class="{{ $chipBase }} {{ ! request('status') ? $chipOn : $chipOff }}">All</a>
                <a href="{{ $chipUrl(['status' => request('status') === 'available' ? null : 'available', 'in_stock' => request('status') === 'available' ? null : 1]) }}"
                   class="{{ $chipBase }} {{ request('status') === 'available' ? $chipOn : $chipOff }}">Available</a>
                <a href="{{ $chipUrl(['status' => request('status') === 'sold' ? null : 'sold', 'in_stock' => null]) }}"
                   class="{{ $chipBase }} {{ request('status') === 'sold' ? $chipOn : $chipOff }}">Sold Out</a>
                <span class="mx-1 hidden h-5 w-px bg-neutral-200 sm:block"></span>
                <a href="{{ $chipUrl(['featured' => request('featured') ? null : 1]) }}" class="{{ $chipBase }} {{ request('featured') ? $chipOn : $chipOff }}">Featured</a>
                <a href="{{ $chipUrl(['on_offer' => request('on_offer') ? null : 1]) }}" class="{{ $chipBase }} {{ request('on_offer') ? $chipOn : $chipOff }}">On Offer</a>
            </div>
        </div>

        {{-- ===== RESULTS HEADER: count + sort ===== --}}
        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-black tracking-tight text-neutral-900">
                Shop <span class="text-neutral-400">—</span>
                <span class="text-red-600">{{ ['latest' => 'Latest First', 'price_low' => 'Price: Low to High', 'price_high' => 'Price: High to Low', 'name_asc' => 'Name A–Z', 'name_desc' => 'Name Z–A'][$sort] ?? 'Latest First' }}</span>
            </h2>

            <div class="flex items-center gap-2">
                <span class="text-sm text-neutral-500">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}</span>
                <form method="GET" action="{{ route('shop.index') }}">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" aria-label="Sort karen"
                            class="rounded-full border-2 border-neutral-200 bg-white px-3.5 py-2 text-sm font-semibold text-neutral-700 focus:border-red-500 focus:outline-none">
                        <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price: Low → High</option>
                        <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price: High → Low</option>
                        <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Name: A → Z</option>
                        <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Name: Z → A</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- ===== ACTIVE FILTERS ===== --}}
        @if($activeFiltersCount > 0)
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Active:</span>

                @if(request('search'))
                    <a href="{{ $chipUrl(['search' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">"{{ Str::limit(request('search'), 20) }}" <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('brand'))
                    @php $selectedBrand = $brands->firstWhere('slug', request('brand')) ?? $brands->firstWhere('name', request('brand')); @endphp
                    <a href="{{ $chipUrl(['brand' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">{{ $selectedBrand->name ?? request('brand') }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('category'))
                    @php $selectedCat = $categories->firstWhere('slug', request('category')); @endphp
                    <a href="{{ $chipUrl(['category' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">{{ $selectedCat->name ?? request('category') }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('scale'))
                    <a href="{{ $chipUrl(['scale' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">{{ request('scale') }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('condition'))
                    <a href="{{ $chipUrl(['condition' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">{{ \App\Models\Product::CONDITIONS[request('condition')] ?? ucfirst(request('condition')) }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('min_price') || request('max_price'))
                    <a href="{{ $chipUrl(['min_price' => null, 'max_price' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">Rs {{ request('min_price') ?? '0' }} – {{ request('max_price') ?? '∞' }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('status'))
                    <a href="{{ $chipUrl(['status' => null, 'in_stock' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">{{ request('status') === 'sold' ? 'Sold Out' : 'Available' }} <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('featured'))
                    <a href="{{ $chipUrl(['featured' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">Featured <span aria-hidden="true">✕</span></a>
                @endif
                @if(request('on_offer'))
                    <a href="{{ $chipUrl(['on_offer' => null]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 hover:bg-red-100">On Offer <span aria-hidden="true">✕</span></a>
                @endif

                <a href="{{ route('shop.index') }}" class="text-xs font-bold text-red-600 underline hover:text-red-700">Clear All</a>
            </div>
        @endif

        {{-- ===== PRODUCTS (Design C rows) ===== --}}
        @if($products->count() > 0)
            <div class="mt-5 grid gap-3 sm:gap-4 lg:grid-cols-2">
                @foreach($products as $product)
                    <x-public.product-row :product="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="mt-5 rounded-2xl border border-neutral-200 bg-white p-12 text-center shadow-sm">
                <svg class="mx-auto mb-4 h-14 w-14 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <h3 class="text-lg font-bold text-neutral-900">Koi product nahi mila</h3>
                <p class="mt-1 text-sm text-neutral-500">Filters badal kar dobara try karen — ya WhatsApp par pooch lein, shayad stock mein ho.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('shop.index') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-600">Clear All Filters</a>
                    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-green-600">
                        <x-public.whatsapp-icon class="h-4 w-4" /> WhatsApp Par Poochhen
                    </a>
                </div>
            </div>
        @endif
    </section>

@endsection
