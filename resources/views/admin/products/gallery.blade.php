<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.products.index') }}" class="hover:text-violet-400 transition">← Back to Products</a>
                </div>
                <h2 class="text-lg font-bold text-white">Image Gallery: {{ $product->name }}</h2>
                <p class="text-xs text-slate-500">{{ $product->images->count() }} {{ $product->images->count() == 1 ? 'image' : 'images' }} · SKU: {{ $product->sku }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.04] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.08] transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Product
                </a>
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View Public
                </a>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Product Info Bar --}}
    <div class="mb-6 rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-5">
        <div class="flex items-center gap-4 flex-wrap">
            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500/20 to-cyan-500/20 border border-violet-500/20 overflow-hidden flex-shrink-0">
                @if($product->primaryImage)
                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                @else
                    <svg class="h-8 w-8 text-violet-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-bold text-white text-lg">{{ $product->name }}</div>
                <div class="flex items-center gap-3 mt-1 text-xs text-slate-500 flex-wrap">
                    <span class="font-mono">{{ $product->sku }}</span>
                    <span>·</span>
                    <span>{{ $product->category->name ?? 'Uncategorized' }}</span>
                    <span>·</span>
                    <span class="font-bold text-cyan-400">Rs {{ number_format($product->final_price) }}</span>
                    <span>·</span>
                    <span class="font-bold {{ $product->stock_quantity > 0 ? 'text-emerald-400' : 'text-red-400' }}">Stock: {{ $product->stock_quantity }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-cyan-500/20 to-violet-500/20 border border-cyan-400/30 px-3 py-1.5 text-sm font-bold text-cyan-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $product->images->count() }} Images
                </span>
            </div>
        </div>
    </div>

    @if($product->images->count() > 0)
    {{-- Images Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($product->images as $index => $image)
        <div class="group relative rounded-2xl overflow-hidden border-2 {{ $image->is_primary ? 'border-violet-500 shadow-xl shadow-violet-500/20' : 'border-white/10' }} bg-white/[0.02] hover:border-cyan-400/50 transition-all duration-300">
            {{-- Image --}}
            <div class="relative aspect-square overflow-hidden cursor-zoom-in"
                 onclick="openLightbox({{ $index }})">
                <img src="{{ asset('storage/' . $image->image_path) }}"
                    alt="{{ $product->name }}"
                    class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">

                {{-- Image Number --}}
                <div class="absolute top-2 left-2 rounded-lg bg-black/70 backdrop-blur-sm px-2.5 py-1 text-xs font-bold text-white">
                    #{{ $index + 1 }}
                </div>

                {{-- MAIN Badge --}}
                @if($image->is_primary)
                <div class="absolute top-2 right-2 rounded-lg bg-gradient-to-r from-violet-500 to-purple-600 px-2.5 py-1 text-[10px] font-black text-white uppercase tracking-wider shadow-lg">
                    ★ MAIN
                </div>
                @endif

                {{-- Zoom Hint Overlay --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <div class="rounded-full bg-white/20 backdrop-blur-sm p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Image Info Bar --}}
            <div class="p-3 flex items-center justify-between gap-2 bg-black/30">
                <div class="text-[10px] text-slate-400">
                    @if($image->is_primary)
                        <span class="text-violet-400 font-bold">Primary Image</span>
                    @else
                        <span>Sort: {{ $image->sort_order }}</span>
                    @endif
                </div>
                <div class="flex gap-1">
                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-cyan-500/20 hover:text-cyan-400 transition" title="Open in new tab">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Quick Actions --}}
    <div class="mt-6 rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5 flex items-center justify-between flex-wrap gap-3">
        <div class="text-sm text-slate-400">
            💡 <span class="font-bold text-white">Tip:</span> To add more images, manage primary image or reorder — click "Edit Product"
        </div>
        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add / Manage Images
        </a>
    </div>

    {{-- Lightbox Modal --}}
    <div id="lightbox" class="hidden fixed inset-0 z-50 bg-black/95 backdrop-blur-md items-center justify-center p-4">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 z-10 flex h-12 w-12 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="absolute top-5 left-1/2 -translate-x-1/2 rounded-full bg-black/60 backdrop-blur-sm px-4 py-1.5 text-sm font-bold text-white">
            <span id="lightboxCounter">1 / {{ $product->images->count() }}</span>
        </div>

        @if($product->images->count() > 1)
        <button onclick="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 flex h-14 w-14 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 flex h-14 w-14 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        @endif

        <img id="lightboxImage" src="" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain rounded-lg shadow-2xl">
    </div>

    <script>
        const productImages = [
            @foreach($product->images as $image)
            "{{ asset('storage/' . $image->image_path) }}",
            @endforeach
        ];

        let currentIndex = 0;

        function openLightbox(index) {
            if (productImages.length === 0) return;
            currentIndex = index;
            updateLightbox();
            const lb = document.getElementById('lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lb = document.getElementById('lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function updateLightbox() {
            document.getElementById('lightboxImage').src = productImages[currentIndex];
            document.getElementById('lightboxCounter').textContent = (currentIndex + 1) + ' / ' + productImages.length;
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % productImages.length;
            updateLightbox();
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + productImages.length) % productImages.length;
            updateLightbox();
        }

        document.addEventListener('keydown', function(e) {
            const lb = document.getElementById('lightbox');
            if (lb.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevImage();
            if (e.key === 'ArrowRight') nextImage();
        });
    </script>

    @else
    {{-- No Images State --}}
    <div class="rounded-2xl border-2 border-dashed border-white/10 bg-white/[0.02] p-12 text-center">
        <div class="flex flex-col items-center gap-4">
            <div class="rounded-full bg-white/[0.04] p-5">
                <svg class="h-12 w-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <div class="text-xl font-bold text-white mb-2">No Images Yet</div>
                <p class="text-sm text-slate-500 mb-4">This product doesn't have any images. Add images to make it look great!</p>
                <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Images Now
                </a>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>