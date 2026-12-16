@extends('layouts.public')

@section('title', $product->name . ' — ' . $storeName)
@section('meta_description', Str::limit($product->description ?? ('Premium diecast model — ' . $product->name . ' (' . $product->condition_label . ') sirf Rs ' . number_format($product->final_price) . ' mein.'), 160))
@section('og_type', 'product')
@section('og_title', $product->name)
@section('og_description', Str::limit($product->description ?? '', 160))

@section('og_extra')
    @if($product->primaryImage)
        <meta property="og:image" content="{{ $product->primaryImage->url }}">
    @endif
    <meta property="og:url" content="{{ route('products.show', $product->slug) }}">
    <meta property="product:price:amount" content="{{ $product->final_price }}">
    <meta property="product:price:currency" content="PKR">
    <meta property="product:availability" content="{{ $product->is_available ? 'in stock' : 'out of stock' }}">
@endsection

@section('content')

    @php
        $primaryImage = $product->primaryImage ?? $product->images->first();
        $available = $product->is_available;
        $conditionDetail = [
            'new' => 'New',
            'carded' => 'Carded — sealed pack',
            'loose' => 'Loose — baghair card ke',
            'used' => 'Used',
        ][$product->condition] ?? $product->condition_label;
    @endphp

    {{-- ===== BREADCRUMB ===== --}}
    <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-1.5 text-sm text-neutral-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-red-600">Home</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('shop.index') }}" class="hover:text-red-600">Shop</a>
            @if($product->category)
                <span aria-hidden="true">›</span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-red-600">{{ $product->category->name }}</a>
            @endif
            <span aria-hidden="true">›</span>
            <span class="max-w-[220px] truncate font-semibold text-neutral-900">{{ $product->name }}</span>
        </nav>
    </div>

    {{-- ===== PRODUCT ===== --}}
    <section class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">

            {{-- Gallery --}}
            <div>
                <div class="relative aspect-square overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-sm {{ $product->images->count() > 0 ? 'cursor-zoom-in' : '' }}"
                     @if($product->images->count() > 0) onclick="openLightbox(currentImageIndex)" @endif>
                    @if($product->images->count() > 0)
                        <img id="mainImage" src="{{ $product->images->first()->url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-opacity duration-200 {{ $available ? '' : 'grayscale-[25%]' }}">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-neutral-100">
                            <svg class="h-32 w-32 text-neutral-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        </div>
                    @endif

                    <x-public.condition-badge :condition="$product->condition" class="absolute left-3 top-3 px-3 py-1 text-xs" />

                    @if(! $available)
                        <span class="absolute right-3 top-3 rounded-md bg-neutral-900 px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-white">Sold Out</span>
                    @endif

                    @if($product->images->count() > 1)
                        <span id="imageCounter" class="absolute bottom-3 right-3 rounded-full bg-neutral-900/70 px-3 py-1 text-xs font-bold text-white">1 / {{ $product->images->count() }}</span>
                    @endif
                </div>

                @if($product->images->count() > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                        @foreach($product->images as $index => $image)
                            <button type="button" onclick="changeImage({{ $index }})" data-thumb-index="{{ $index }}"
                                    class="thumb-btn h-16 w-16 shrink-0 overflow-hidden rounded-xl border-2 {{ $index === 0 ? 'border-red-600' : 'border-neutral-200' }} transition hover:border-red-400 sm:h-20 sm:w-20">
                                <img src="{{ $image->thumbnail_url }}" alt="{{ $product->name }} — photo {{ $index + 1 }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <p class="mt-3 text-center text-xs text-neutral-400">Photo par click karen — bari photo khul jayegi. Jo car photo mein hai, wohi milegi.</p>
            </div>

            {{-- Info --}}
            <div>
                @if($product->category)
                    <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="text-xs font-extrabold uppercase tracking-[0.15em] text-red-600 hover:text-red-700">{{ $product->category->name }}</a>
                @endif

                <h1 class="mt-2 text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl">{{ $product->name }}</h1>

                <p class="mt-2 text-sm text-neutral-500">
                    Product Code: <span class="font-bold text-neutral-900">{{ $product->sku }}</span>
                    @if($product->series) · {{ $product->series }} @endif
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="text-4xl font-black text-neutral-900">Rs {{ number_format($product->final_price) }}</span>
                    @if($product->has_discount)
                        <span class="text-lg font-medium text-neutral-400 line-through">Rs {{ number_format($product->selling_price) }}</span>
                        <span class="rounded-md bg-red-600 px-2 py-1 text-xs font-black text-white">-{{ $product->discount_percentage }}%</span>
                    @endif

                    @if($available)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> In Stock
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-sm font-bold text-red-700">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span> Sold Out
                        </span>
                    @endif
                </div>

                @if($available && $product->stock_quantity <= 3)
                    <p class="mt-2 text-sm font-semibold text-amber-600">Sirf {{ $product->stock_quantity }} bache hain — jaldi order karen.</p>
                @endif

                {{-- Specs --}}
                <div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">
                    <dl class="divide-y divide-neutral-100">
                        @if($product->brand)
                            <div class="flex items-center justify-between px-4 py-3">
                                <dt class="text-sm text-neutral-500">Brand</dt>
                                <dd class="text-sm font-bold text-neutral-900">{{ $product->brand->name }}</dd>
                            </div>
                        @endif
                        @if($product->scale)
                            <div class="flex items-center justify-between px-4 py-3">
                                <dt class="text-sm text-neutral-500">Scale</dt>
                                <dd class="text-sm font-bold text-neutral-900">{{ $product->scale }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between px-4 py-3">
                            <dt class="text-sm text-neutral-500">Condition</dt>
                            <dd class="flex items-center gap-2">
                                <x-public.condition-badge :condition="$product->condition" />
                                <span class="text-sm font-bold text-neutral-900">{{ $conditionDetail }}</span>
                            </dd>
                        </div>
                        @if($product->series)
                            <div class="flex items-center justify-between px-4 py-3">
                                <dt class="text-sm text-neutral-500">Series</dt>
                                <dd class="text-sm font-bold text-neutral-900">{{ $product->series }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between px-4 py-3">
                            <dt class="text-sm text-neutral-500">Product Code</dt>
                            <dd class="text-sm font-bold text-neutral-900">{{ $product->sku }}</dd>
                        </div>
                        <div class="flex items-center justify-between px-4 py-3">
                            <dt class="text-sm text-neutral-500">Availability</dt>
                            <dd class="text-sm font-bold {{ $available ? 'text-emerald-600' : 'text-red-600' }}">{{ $available ? 'In Stock' : 'Sold Out' }}</dd>
                        </div>
                    </dl>
                </div>

                @if($product->description)
                    <p class="mt-5 leading-relaxed text-neutral-700">{{ $product->description }}</p>
                @endif

                {{-- Order buttons --}}
                @if($available)
                    <div class="mt-6 space-y-3">
                        <a href="{{ $whatsappOrderUrl }}" target="_blank" rel="noopener noreferrer"
                           class="flex w-full items-center justify-center gap-2.5 rounded-full bg-green-500 px-6 py-4 text-base font-bold text-white shadow-sm transition hover:bg-green-600">
                            <x-public.whatsapp-icon class="h-6 w-6" /> Order on WhatsApp
                        </a>

                        <button type="button" id="photoShareBtn"
                                data-image-url="{{ $primaryImage?->url }}"
                                data-image-name="{{ $product->sku }}"
                                data-share-text="{{ $whatsappMessage }}"
                                data-fallback-url="{{ $whatsappOrderUrl }}"
                                class="flex w-full items-center justify-center gap-2.5 rounded-full border-2 border-neutral-900 bg-white px-6 py-3.5 text-base font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Photo ke sath order karen
                        </button>

                        <p class="text-center text-xs leading-relaxed text-neutral-400">
                            Photo wala button dabane se yehi photo WhatsApp par chali jayegi — shop ko foran pata chal jayega konsi car chahiye. Jahan photo share support na ho, wahan photo ke link wala message khul jayega.
                        </p>
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-6 text-center">
                        <div class="text-2xl font-black uppercase tracking-wide text-red-600">Sold Out</div>
                        <p class="mt-1 text-sm text-neutral-600">Yeh product bik chuka hai.</p>

                        <div class="mt-4 space-y-3">
                            <span class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-full bg-neutral-200 px-6 py-3.5 text-base font-bold text-neutral-400">
                                <x-public.whatsapp-icon class="h-5 w-5" /> Order on WhatsApp
                            </span>
                            <span class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-full border-2 border-neutral-200 bg-white px-6 py-3 text-base font-bold text-neutral-400">
                                Photo ke sath order karen
                            </span>
                        </div>

                        <a href="https://wa.me/{{ $store['whatsapp'] }}?text={{ urlencode('Assalam-o-Alaikum! Kya aap ke paas ' . $product->name . ' jaisa koi aur model hai?') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="mt-4 inline-flex items-center gap-2 rounded-full bg-green-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-green-600">
                            <x-public.whatsapp-icon class="h-4 w-4" /> Aisa Model Poochhen
                        </a>
                    </div>
                @endif

                {{-- Trust chips --}}
                <div class="mt-6 grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-xl border border-neutral-200 bg-white px-2 py-3 text-xs font-bold text-neutral-700 shadow-sm">Asal Photo — Wohi Car</div>
                    <div class="rounded-xl border border-neutral-200 bg-white px-2 py-3 text-xs font-bold text-neutral-700 shadow-sm">Condition Pehle Dekhen</div>
                    <div class="rounded-xl border border-neutral-200 bg-white px-2 py-3 text-xs font-bold text-neutral-700 shadow-sm">WhatsApp Par Asaan Order</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== LIGHTBOX ===== --}}
    @if($product->images->count() > 0)
    <div id="lightbox" class="fixed inset-0 z-[100] hidden bg-black/95">
        <button type="button" onclick="closeLightbox()" class="absolute right-4 top-4 z-10 flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Band karen">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="absolute left-1/2 top-5 z-10 -translate-x-1/2 rounded-full bg-black/60 px-4 py-1.5 text-sm font-bold text-white">
            <span id="lightboxCounter">1 / {{ $product->images->count() }}</span>
        </div>

        @if($product->images->count() > 1)
            <button type="button" onclick="prevImage()" class="absolute left-3 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Pichhli photo">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" onclick="nextImage()" class="absolute right-3 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Agli photo">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        @endif

        <div class="flex h-full w-full items-center justify-center p-4 sm:p-12" onclick="if(event.target === this) closeLightbox()">
            <img id="lightboxImage" src="{{ $product->images->first()->url }}" alt="{{ $product->name }}" class="max-h-full max-w-full rounded-lg object-contain shadow-2xl">
        </div>

        @if($product->images->count() > 1)
            <div class="absolute bottom-4 left-1/2 z-10 flex max-w-[92vw] -translate-x-1/2 gap-2 overflow-x-auto rounded-2xl bg-black/60 p-2">
                @foreach($product->images as $index => $image)
                    <button type="button" onclick="setLightboxImage({{ $index }})" data-lb-thumb="{{ $index }}"
                            class="lb-thumb h-14 w-14 shrink-0 overflow-hidden rounded-lg border-2 {{ $index === 0 ? 'border-white' : 'border-white/20' }}">
                        <img src="{{ $image->thumbnail_url }}" alt="" class="h-full w-full object-cover">
                    </button>
                @endforeach
            </div>
        @endif
    </div>
    @endif

    {{-- ===== REVIEWS ===== --}}
    <section id="reviews" class="border-t border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            @if(session('review_success'))
                <div class="mb-6 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
                    <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('review_success') }}
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-3">
                {{-- Review form --}}
                <div>
                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-6">
                        <h3 class="text-lg font-black text-neutral-900">Review Likhen</h3>
                        <p class="mt-1 text-xs text-neutral-500">Is model ke baare mein apna tajurba share karen</p>

                        @if($errors->any())
                            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-semibold text-red-700">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('reviews.store') }}" class="mt-5 space-y-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label class="mb-1.5 block text-[11px] font-extrabold uppercase tracking-wider text-neutral-500">Aap Ka Naam *</label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                                       class="w-full rounded-lg border-2 border-neutral-200 bg-white px-3 py-2 text-sm text-neutral-900 focus:border-red-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-[11px] font-extrabold uppercase tracking-wider text-neutral-500">Sheher</label>
                                <input type="text" name="customer_city" value="{{ old('customer_city') }}" placeholder="Masalan: Karachi"
                                       class="w-full rounded-lg border-2 border-neutral-200 bg-white px-3 py-2 text-sm text-neutral-900 placeholder-neutral-400 focus:border-red-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-[11px] font-extrabold uppercase tracking-wider text-neutral-500">Rating *</label>
                                <div class="flex flex-row-reverse justify-end gap-1">
                                    @for($i = 5; $i >= 1; $i--)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" {{ old('rating', 5) == $i ? 'checked' : '' }}>
                                            <svg class="h-7 w-7 text-neutral-300 transition peer-checked:text-amber-400 hover:text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </label>
                                    @endfor
                                </div>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-[11px] font-extrabold uppercase tracking-wider text-neutral-500">Aap Ka Review *</label>
                                <textarea name="message" rows="4" required minlength="10" maxlength="1000" placeholder="Apna tajurba likhen..."
                                          class="w-full resize-none rounded-lg border-2 border-neutral-200 bg-white px-3 py-2 text-sm text-neutral-900 placeholder-neutral-400 focus:border-red-500 focus:outline-none">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="w-full rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-600">Review Bhejen</button>
                            <p class="text-center text-[11px] text-neutral-400">Review admin approval ke baad publish hoga</p>
                        </form>
                    </div>
                </div>

                {{-- Reviews list --}}
                <div class="lg:col-span-2">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-neutral-900">Customer Reviews</h3>
                            <p class="mt-1 text-xs text-neutral-500">{{ $reviews->count() }} {{ $reviews->count() == 1 ? 'review' : 'reviews' }}</p>
                        </div>
                        @if($reviewStats['avg_rating'] > 0)
                            <div class="flex items-center gap-3 rounded-2xl border border-neutral-200 bg-neutral-50 px-5 py-3">
                                <div class="text-3xl font-black text-neutral-900">{{ $reviewStats['avg_rating'] }}</div>
                                <div>
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= round($reviewStats['avg_rating']) ? 'text-amber-400' : 'text-neutral-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <div class="text-[11px] text-neutral-500">{{ $reviewStats['total'] }} total</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @forelse($reviews as $review)
                            <article class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm">
                                <div class="mb-3 flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-600 font-bold text-white">{{ strtoupper(substr($review->customer_name, 0, 1)) }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-neutral-900">{{ $review->customer_name }}</span>
                                            <span class="text-[11px] text-neutral-400">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="mt-1 flex items-center gap-0.5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-neutral-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                            @if($review->customer_city)
                                                <span class="ml-1 text-[11px] text-neutral-400">{{ $review->customer_city }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm leading-relaxed text-neutral-700">{{ $review->message }}</p>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-10 text-center">
                                <h4 class="text-lg font-bold text-neutral-900">Abhi koi review nahi</h4>
                                <p class="mt-1 text-sm text-neutral-500">Is model ka pehla review aap likhen!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== RELATED PRODUCTS ===== --}}
    @if($relatedProducts->count() > 0)
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6">
            <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">You May Also Like</div>
            <h2 class="mt-1 text-2xl font-black tracking-tight text-neutral-900 sm:text-3xl">Related Products</h2>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach($relatedProducts as $related)
                <x-public.product-card :product="$related" />
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== RECENTLY ADDED ===== --}}
    @if($recentProducts->count() > 0)
    <section class="border-t border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Fresh Stock</div>
                    <h2 class="mt-1 text-2xl font-black tracking-tight text-neutral-900 sm:text-3xl">Recently Added</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">View All →</a>
            </div>
            <div class="grid gap-3 sm:gap-4 lg:grid-cols-2">
                @foreach($recentProducts as $recent)
                    <x-public.product-row :product="$recent" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection

@push('scripts')
<script>
    // ===== Gallery =====
    const productImages = @json($product->images->map(fn ($image) => $image->url)->values());
    let currentImageIndex = 0;
    let lightboxIndex = 0;

    function changeImage(index) {
        if (index < 0 || index >= productImages.length) return;
        currentImageIndex = index;

        const mainImage = document.getElementById('mainImage');
        if (mainImage) {
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.src = productImages[index];
                mainImage.style.opacity = '1';
            }, 120);
        }

        const counter = document.getElementById('imageCounter');
        if (counter) counter.textContent = (index + 1) + ' / ' + productImages.length;

        document.querySelectorAll('.thumb-btn').forEach((btn, i) => {
            btn.classList.toggle('border-red-600', i === index);
            btn.classList.toggle('border-neutral-200', i !== index);
        });
    }

    function openLightbox(index) {
        if (productImages.length === 0) return;
        const lightbox = document.getElementById('lightbox');
        if (!lightbox) return;
        lightboxIndex = (index >= 0 && index < productImages.length) ? index : 0;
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

        document.querySelectorAll('.lb-thumb').forEach((btn, i) => {
            btn.classList.toggle('border-white', i === lightboxIndex);
            btn.classList.toggle('border-white/20', i !== lightboxIndex);
        });

        changeImage(lightboxIndex);
    }

    document.addEventListener('keydown', function (e) {
        const lightbox = document.getElementById('lightbox');
        if (!lightbox || lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
    });

    // ===== "Photo ke sath order karen" — Web Share se asal photo file bhejen =====
    // Jahan photo share support na ho (aksar desktop), wahan photo-link wala
    // WhatsApp message khul jata hai — button har haal mein kaam karta hai.
    (function () {
        const btn = document.getElementById('photoShareBtn');
        if (!btn) return;

        btn.addEventListener('click', async function () {
            const fallbackUrl = btn.dataset.fallbackUrl;
            const imageUrl = btn.dataset.imageUrl;
            const text = btn.dataset.shareText || '';

            try {
                if (imageUrl && navigator.share) {
                    const response = await fetch(imageUrl);
                    if (!response.ok) throw new Error('photo load nahi hui');

                    const blob = await response.blob();
                    const ext = (blob.type.split('/')[1] || 'jpg').replace('jpeg', 'jpg');
                    const file = new File([blob], (btn.dataset.imageName || 'diecast') + '.' + ext, { type: blob.type });

                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({ files: [file], text: text });
                        return;
                    }
                }
            } catch (err) {
                // Customer ne share cancel kiya to kuch na karen; baqi har surat mein fallback
                if (err && err.name === 'AbortError') return;
            }

            window.open(fallbackUrl, '_blank', 'noopener');
        });
    })();
</script>
@endpush
