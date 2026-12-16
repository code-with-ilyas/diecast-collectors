@extends('layouts.public')

@section('title', $storeName . ' — Diecast Cars Pakistan')
@section('meta_description', 'Hot Wheels, Mini GT, Matchbox aur rare diecast models — asal photos aur condition ke sath. Order seedha WhatsApp par.')

@section('content')

    {{-- ===== HERO ===== --}}
    <section id="hero" class="border-b border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-wider text-red-600">
                        <span class="h-2 w-2 rounded-full bg-red-600"></span>
                        {{ $hero['badge'] }}
                    </span>

                    <h1 class="mt-5 text-4xl font-black leading-[1.05] tracking-tight text-neutral-900 sm:text-5xl lg:text-6xl">
                        {{ $hero['title_line1'] }}
                        <span class="block text-red-600">{{ $hero['title_line2'] }}</span>
                    </h1>

                    <p class="mt-4 max-w-lg text-base leading-relaxed text-neutral-600 sm:text-lg">{{ $hero['subtitle'] }}</p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">
                            {{ $hero['btn_primary'] }}
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-600">
                            <x-public.whatsapp-icon class="h-4 w-4" /> WhatsApp Par Order
                        </a>
                        <a href="#categories" class="inline-flex items-center gap-2 rounded-full border-2 border-neutral-900 px-6 py-3 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                            {{ $hero['btn_secondary'] }}
                        </a>
                    </div>

                    <div class="mt-10 flex gap-8 sm:gap-12">
                        <div>
                            <div class="text-3xl font-black text-neutral-900">{{ $totalProducts }}<span class="text-red-600">+</span></div>
                            <div class="mt-1 text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-500">{{ $statsLabels['models'] }}</div>
                        </div>
                        <div class="border-l border-neutral-200 pl-8 sm:pl-12">
                            <div class="text-3xl font-black text-neutral-900">{{ $totalCategories }}<span class="text-red-600">+</span></div>
                            <div class="mt-1 text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-500">{{ $statsLabels['categories'] }}</div>
                        </div>
                        <div class="border-l border-neutral-200 pl-8 sm:pl-12">
                            <div class="text-3xl font-black text-neutral-900">{{ $totalSold }}<span class="text-green-600">✓</span></div>
                            <div class="mt-1 text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-500">{{ $statsLabels['sold'] }}</div>
                        </div>
                    </div>
                </div>

                {{-- Featured model card --}}
                <div class="relative">
                    @php
                        $heroImage = !empty($hero['image'])
                            ? asset('storage/' . $hero['image'])
                            : ($featuredProduct?->display_image?->url);
                        $displayName = !empty($hero['featured_name']) ? $hero['featured_name'] : ($featuredProduct->name ?? 'New Collection');
                        $displayPrice = !empty($hero['featured_price']) ? $hero['featured_price'] : ($featuredProduct ? 'Rs ' . number_format($featuredProduct->final_price) : null);
                    @endphp

                    <div class="relative aspect-[4/3] overflow-hidden rounded-3xl border border-neutral-200 bg-neutral-100 shadow-sm lg:aspect-square">
                        @if($heroImage)
                            <img src="{{ $heroImage }}" alt="{{ $displayName }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center">
                                <svg class="h-32 w-32 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                            </div>
                        @endif

                        @if($featuredProduct)
                            <x-public.condition-badge :condition="$featuredProduct->condition" class="absolute left-3 top-3" />
                        @endif
                    </div>

                    @if($featuredProduct)
                        <a href="{{ route('products.show', $featuredProduct->slug) }}"
                           class="absolute -bottom-4 left-4 right-4 rounded-2xl border border-neutral-200 bg-white p-4 shadow-lg transition hover:border-red-300 sm:right-auto sm:min-w-[16rem]">
                            <div class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-red-600">{{ $hero['featured_label'] }}</div>
                            <div class="mt-1 truncate text-sm font-bold text-neutral-900">{{ $displayName }}</div>
                            @if($displayPrice)
                                <div class="mt-0.5 text-sm font-black text-neutral-900">{{ $displayPrice }}</div>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURED PRODUCTS ===== --}}
    @if($featuredProducts->count() > 0)
    <section id="featured" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Handpicked</div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Featured Products</h2>
            </div>
            <a href="{{ route('shop.index', ['featured' => 1]) }}" class="text-sm font-bold text-red-600 hover:text-red-700">View All →</a>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach($featuredProducts as $product)
                <x-public.product-card :product="$product" />
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== LATEST ARRIVALS (Design C rows) ===== --}}
    <section id="products" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Fresh Stock</div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Latest Arrivals</h2>
                <p class="mt-1 text-sm text-neutral-500">Naye models — asal photo aur condition pehle dekhen, phir order karen.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">View All →</a>
        </div>

        @if($latestProducts->count() > 0)
            <div class="grid gap-3 sm:gap-4 lg:grid-cols-2">
                @foreach($latestProducts as $product)
                    <x-public.product-row :product="$product" />
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-neutral-200 bg-white p-10 text-center text-neutral-500">Abhi koi product nahi hai — jald aa raha hai.</div>
        @endif
    </section>

    {{-- ===== POPULAR COLLECTIONS ===== --}}
    <section id="categories" class="border-y border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Collections</div>
                    <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Popular Collections</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">Shop All →</a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @forelse($categories as $category)
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                       class="group overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-50 transition hover:border-red-300 hover:bg-white hover:shadow-md">
                        <div class="relative aspect-[16/10] overflow-hidden bg-neutral-100">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <svg class="h-12 w-12 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                </div>
                            @endif
                            <span class="absolute bottom-2 left-2 rounded-full bg-neutral-900/85 px-2.5 py-1 text-[11px] font-bold text-white">{{ $category->products_count }} models</span>
                        </div>
                        <div class="p-4">
                            <div class="font-bold text-neutral-900">{{ $category->name }}</div>
                            @if($category->description)
                                <p class="mt-1 line-clamp-2 text-xs text-neutral-500">{{ $category->description }}</p>
                            @endif
                            <div class="mt-2 text-xs font-bold text-red-600">Shop karen →</div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-neutral-200 bg-neutral-50 p-10 text-center text-neutral-500">Abhi koi collection nahi hai.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== SPECIAL OFFERS ===== --}}
    @if($activeOffers->count() > 0)
    <section id="offers" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">
                    <span class="h-2 w-2 rounded-full bg-red-600"></span> Limited Time
                </div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Special <span class="text-red-600">Offers</span></h2>
                <p class="mt-1 text-sm text-neutral-500">{{ $activeOffers->count() }} active {{ $activeOffers->count() == 1 ? 'offer' : 'offers' }} — khatam honay se pehle order karen.</p>
            </div>
            <a href="{{ route('offers.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">All Offers →</a>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach($activeOffers as $offer)
                @foreach($offer->items as $item)
                    @php $product = $item->product; @endphp
                    @if($product)
                        <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm transition hover:border-red-400 hover:shadow-md">
                            <a href="{{ route('offers.show', $offer->slug) }}" class="absolute inset-0 z-[1]" aria-label="{{ $product->name }}"></a>

                            <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
                                @if($product->display_image)
                                    <img src="{{ $product->display_image->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <svg class="h-14 w-14 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                    </div>
                                @endif

                                @if($item->discount_percentage > 0)
                                    <span class="absolute left-2 top-2 z-[2] rounded-md bg-red-600 px-2 py-0.5 text-[11px] font-black text-white">-{{ $item->discount_percentage }}%</span>
                                @endif
                                <span class="absolute right-2 top-2 z-[2] max-w-[60%] truncate rounded-md bg-neutral-900 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-white">{{ $offer->badge_text ?: $offer->title }}</span>
                            </div>

                            <div class="flex flex-1 flex-col p-3 sm:p-4">
                                <h3 class="line-clamp-2 text-sm font-bold leading-snug text-neutral-900">{{ $product->name }}</h3>
                                <p class="mt-1 truncate text-xs text-neutral-500">{{ $product->category?->name }} · {{ $product->sku }}</p>

                                <div class="mt-2 flex flex-wrap items-baseline gap-x-2">
                                    <span class="text-base font-black text-red-600">Rs {{ number_format($item->offer_price) }}</span>
                                    @if($item->original_price > $item->offer_price)
                                        <span class="text-xs font-medium text-neutral-400 line-through">Rs {{ number_format($item->original_price) }}</span>
                                        <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700">Save Rs {{ number_format($item->savings) }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto pt-3">
                                    <a href="{{ \App\Support\WhatsApp::offerOrderUrl($offer, $item) }}" target="_blank" rel="noopener noreferrer"
                                       class="relative z-[2] flex w-full items-center justify-center gap-1.5 rounded-full bg-green-500 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-green-600">
                                        <x-public.whatsapp-icon class="h-4 w-4" /> Order Now
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endif
                @endforeach
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== SOLD GALLERY ===== --}}
    @if($soldOfferItems->count() > 0)
    <section id="gallery" class="border-y border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-neutral-500">Previously Sold</div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Sold Gallery</h2>
                <p class="mt-1 text-sm text-neutral-500">Ye models bik chuke hain — isi tarah ka chahiye to WhatsApp par pooch lein.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach($soldOfferItems as $item)
                    @php $product = $item->product; @endphp
                    @if($product)
                        <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
                            <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
                                @if($product->display_image)
                                    <img src="{{ $product->display_image->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover grayscale-[40%]">
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <svg class="h-14 w-14 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                    </div>
                                @endif
                                <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 -rotate-12 rounded-lg bg-red-600 px-4 py-1.5 text-sm font-black uppercase tracking-[0.2em] text-white shadow-lg">Sold</span>
                                @if($item->sold_at)
                                    <span class="absolute right-2 top-2 rounded-md bg-neutral-900/85 px-2 py-1 text-[10px] font-bold text-white">{{ $item->sold_at->format('d M') }}</span>
                                @endif
                            </div>
                            <div class="p-3 sm:p-4">
                                <div class="truncate text-sm font-bold text-neutral-900">{{ $product->name }}</div>
                                <div class="mt-1 text-xs text-neutral-500">{{ $product->category?->name }} · {{ $product->sku }}</div>
                                <div class="mt-2 text-base font-black text-neutral-400 line-through">Rs {{ number_format($item->offer_price) }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===== CUSTOMER REVIEWS ===== --}}
    @if($featuredReviews->count() > 0)
    <section id="reviews" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Customer Love</div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">What Collectors Say</h2>
            </div>
            @if($reviewStats['total'] > 0)
                <div class="flex items-center gap-3 rounded-2xl border border-neutral-200 bg-white px-5 py-3 shadow-sm">
                    <div class="text-3xl font-black text-neutral-900">{{ $reviewStats['avg_rating'] }}</div>
                    <div>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="h-4 w-4 {{ $i <= round($reviewStats['avg_rating']) ? 'text-amber-400' : 'text-neutral-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <div class="text-[11px] text-neutral-500">{{ $reviewStats['total'] }} reviews</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredReviews as $review)
                <figure class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-neutral-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="mt-3 line-clamp-5 text-sm leading-relaxed text-neutral-700">"{{ $review->message }}"</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3 border-t border-neutral-100 pt-4">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">{{ strtoupper(substr($review->customer_name, 0, 1)) }}</span>
                        <span>
                            <span class="block text-sm font-bold text-neutral-900">{{ $review->customer_name }}</span>
                            @if($review->customer_city)
                                <span class="block text-[11px] text-neutral-500">{{ $review->customer_city }}</span>
                            @endif
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== BLOG ===== --}}
    @if($latestPosts->count() > 0)
    <section id="blog" class="border-y border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">From the Blog</div>
                    <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900">Latest Articles</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">View All Posts →</a>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach($latestPosts as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="group overflow-hidden rounded-2xl border border-neutral-200 bg-white transition hover:border-red-300 hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-neutral-100">
                            @if($post->cover_image_url)
                                <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <svg class="h-12 w-12 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            @if(count($post->tags_array) > 0)
                                <div class="mb-2 flex flex-wrap gap-1.5">
                                    @foreach(array_slice($post->tags_array, 0, 2) as $tag)
                                        <span class="rounded bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-600">#{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <h3 class="line-clamp-2 font-bold text-neutral-900 group-hover:text-red-700">{{ $post->title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm text-neutral-500">{{ $post->excerpt ?: Str::limit(strip_tags($post->content ?? ''), 100) }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-neutral-100 pt-3 text-[11px] text-neutral-500">
                                <span>{{ optional($post->published_at)->format('d M Y') ?? optional($post->created_at)->format('d M Y') }}</span>
                                <span>{{ $post->reading_time ?? 3 }} min read</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===== ABOUT ===== --}}
    <section id="about" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">About Us</div>
                <h2 class="mt-1 text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl">{{ $about['title'] }}</h2>
                <p class="mt-4 leading-relaxed text-neutral-600">{{ $about['text_1'] }}</p>
                <p class="mt-3 leading-relaxed text-neutral-600">{{ $about['text_2'] }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#contact" class="rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">{{ $about['btn_contact'] }}</a>
                    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border-2 border-neutral-900 px-6 py-3 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                        <x-public.whatsapp-icon class="h-4 w-4" /> {{ $about['btn_whatsapp'] }}
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                @foreach([
                    [$about['badge_1_title'], $about['badge_1_label']],
                    [$about['badge_2_title'], $about['badge_2_label']],
                    [$about['badge_3_title'], $about['badge_3_label']],
                    [$about['badge_4_title'], $about['badge_4_label']],
                ] as $badge)
                    <div class="rounded-2xl border border-neutral-200 bg-white p-6 text-center shadow-sm">
                        <div class="text-3xl font-black text-red-600">{{ $badge[0] }}</div>
                        <div class="mt-2 text-[11px] font-bold uppercase tracking-[0.1em] text-neutral-500">{{ $badge[1] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section id="contact" class="mx-auto max-w-7xl scroll-mt-24 px-4 pb-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-neutral-950 px-6 py-12 text-center sm:px-12">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-red-400">{{ $cta['badge'] }}</span>
            <h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ $cta['title'] }}</h2>
            <p class="mx-auto mt-3 max-w-2xl text-neutral-400">{{ $cta['subtitle'] }}</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-green-500 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-600">
                    <x-public.whatsapp-icon class="h-4 w-4" /> {{ $cta['btn_whatsapp'] }}
                </a>
                <a href="mailto:{{ $store['email'] }}" class="inline-flex items-center gap-2 rounded-full border-2 border-white/30 px-6 py-3 text-sm font-bold text-white transition hover:bg-white hover:text-neutral-900">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ $cta['btn_email'] }}
                </a>
            </div>
        </div>
    </section>

@endsection
