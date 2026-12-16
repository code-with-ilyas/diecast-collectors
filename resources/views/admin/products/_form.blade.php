<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Basic Info --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                Basic Information
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                    <textarea name="description" rows="4"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Category</label>
                        <div class="searchable-dropdown relative" data-index="category">
                            <input type="hidden" name="category_id" class="dropdown-hidden-input" value="{{ old('category_id', $product->category_id ?? '') }}">
                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 text-left">
                                <span class="dropdown-label {{ old('category_id', $product->category_id ?? '') ? 'text-white' : 'text-slate-400' }}">
                                    @php
                                        $selectedCategoryId = old('category_id', $product->category_id ?? '');
                                        $selectedCategory = $selectedCategoryId ? $categories->firstWhere('id', $selectedCategoryId) : null;
                                    @endphp
                                    {{ $selectedCategory ? $selectedCategory->name : '— Select Category —' }}
                                </span>
                                <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                                <div class="p-2 border-b border-white/10">
                                    <div class="relative">
                                        <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50" placeholder="Search category...">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>
                                <div class="dropdown-options max-h-60 overflow-y-auto">
                                    <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                        data-id="" data-name="— Select Category —" data-search="select none">
                                        <div class="font-semibold text-slate-400">— Select Category —</div>
                                    </div>
                                    @foreach($categories as $cat)
                                    <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                        data-id="{{ $cat->id }}" data-name="{{ $cat->name }}" data-search="{{ strtolower($cat->name) }}">
                                        <div class="flex items-center justify-between">
                                            <div class="font-semibold text-white truncate">{{ $cat->name }}</div>
                                            @if($cat->products_count ?? false)
                                            <div class="text-[10px] text-cyan-400">{{ $cat->products_count }} products</div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                    <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">No categories found</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Condition *</label>
                        <select name="condition" required class="block w-full px-3 py-2.5 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            @foreach(\App\Models\Product::CONDITIONS as $value => $label)
                            <option value="{{ $value }}" class="bg-[#0f0d14] text-white" {{ old('condition', $product->condition ?? 'new') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Brand</label>
                        <div class="searchable-dropdown relative" data-index="brand">
                            <input type="hidden" name="brand_id" class="dropdown-hidden-input" value="{{ old('brand_id', $product->brand_id ?? '') }}">
                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 text-left">
                                <span class="dropdown-label {{ old('brand_id', $product->brand_id ?? '') ? 'text-white' : 'text-slate-400' }}">
                                    @php
                                        $selectedBrandId = old('brand_id', $product->brand_id ?? '');
                                        $selectedBrand = $selectedBrandId ? ($brands ?? collect())->firstWhere('id', $selectedBrandId) : null;
                                    @endphp
                                    {{ $selectedBrand ? $selectedBrand->name : '— Select Brand —' }}
                                </span>
                                <svg class="h-4 w-4 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="dropdown-menu hidden absolute z-50 mt-1 w-full bg-[#0f0d14] border border-white/10 rounded-lg shadow-2xl shadow-black/60 overflow-hidden">
                                <div class="p-2 border-b border-white/10">
                                    <div class="relative">
                                        <input type="text" class="dropdown-search w-full px-3 py-2 pl-9 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50" placeholder="Search brand...">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>
                                <div class="dropdown-options max-h-60 overflow-y-auto">
                                    <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                        data-id="" data-name="— Select Brand —" data-search="select none">
                                        <div class="font-semibold text-slate-400">— Select Brand —</div>
                                    </div>
                                    @foreach($brands ?? [] as $brandOption)
                                    <div class="dropdown-option px-3 py-2 text-sm cursor-pointer hover:bg-white/[0.06] transition border-b border-white/[0.03]"
                                        data-id="{{ $brandOption->id }}" data-name="{{ $brandOption->name }}" data-search="{{ strtolower($brandOption->name) }}">
                                        <div class="font-semibold text-white truncate">{{ $brandOption->name }}</div>
                                    </div>
                                    @endforeach
                                    <div class="no-results hidden px-3 py-4 text-sm text-center text-slate-500">No brands found — pehle Brands page se brand add karen</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Series</label>
                        <input type="text" name="series" value="{{ old('series', $product->series ?? '') }}" placeholder="Fast & Furious"
                            class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Scale</label>
                        <input type="text" name="scale" value="{{ old('scale', $product->scale ?? '') }}" placeholder="1:64"
                            class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                    </div>
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                Pricing (PKR)
            </h3>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Cost Price *</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? '') }}" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Selling Price *</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? '') }}" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Discount Price</label>
                    <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                </div>
            </div>
        </div>

        {{-- ============ IMAGES SECTION — CUSTOM PICKER ============ --}}
        <div class="rounded-2xl border border-emerald-500/20 bg-gradient-to-b from-emerald-500/[0.03] to-white/[0.01] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-emerald-500/20 text-emerald-400 text-xs font-bold">3</span>
                Product Images
                <span class="ml-auto text-[10px] text-emerald-400 font-normal">Multiple images allowed</span>
            </h3>

            {{-- Existing images (edit mode) --}}
            @if($product && $product->images->count() > 0)
            <div class="mb-4">
                <div class="text-xs font-bold text-slate-400 mb-2">Current Images ({{ $product->images->count() }}):</div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($product->images as $img)
                    <div class="relative group rounded-lg overflow-hidden border border-white/10 bg-white/[0.02]">
                        <img src="{{ $img->thumbnail_url }}" class="w-full h-24 object-cover">
                        @if($img->is_primary)
                            <span class="absolute top-1 left-1 rounded bg-violet-500 px-1.5 py-0.5 text-[9px] font-bold text-white shadow">MAIN</span>
                        @endif
                        <label class="absolute top-1 right-1 bg-red-500/80 hover:bg-red-500 rounded-full p-1 cursor-pointer transition" title="Delete">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="hidden peer">
                            <svg class="h-3 w-3 text-white peer-checked:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <svg class="h-3 w-3 text-white hidden peer-checked:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </label>
                        <label class="absolute bottom-0 left-0 right-0 bg-black/70 px-2 py-1 flex items-center gap-1 cursor-pointer hover:bg-black/85 transition">
                            <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}
                                class="h-3 w-3 text-violet-500 bg-white/10 border-white/20 focus:ring-violet-500/30">
                            <span class="text-[9px] font-bold text-white uppercase tracking-wider">Set Main</span>
                        </label>
                        <div class="absolute top-1 left-1/2 -translate-x-1/2 mt-7">
                            <input type="number" name="sort_orders[{{ $img->id }}]" value="{{ $img->sort_order ?? 0 }}" min="0"
                                class="w-12 px-1 py-0.5 text-[10px] text-center bg-[#0f0d14]/90 border border-white/20 rounded text-white focus:outline-none focus:border-violet-500"
                                title="Sort order">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ===== CUSTOM MULTI-FILE PICKER ===== --}}
            <label class="block text-xs font-bold uppercase tracking-wider text-emerald-400 mb-3">Add Images (one at a time)</label>

            {{-- Hidden actual file input (Laravel needs this) --}}
            <input type="file" name="images[]" multiple accept="image/*" id="imageUploadInput" class="hidden">

            {{-- Custom Picker Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="imagePickerContainer">
                {{-- Add Image Button 1 --}}
                <button type="button" onclick="addNewImageSlot()"
                    class="aspect-square flex flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-emerald-500/40 bg-emerald-500/[0.05] hover:bg-emerald-500/[0.1] hover:border-emerald-500/70 text-emerald-400 transition-all">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span class="text-[10px] font-bold uppercase">Add Image</span>
                </button>
            </div>

            {{-- Hidden input for individual image select --}}
            <input type="file" id="singleImageInput" accept="image/*" class="hidden">

            {{-- Info --}}
            <div class="mt-3 text-[11px] text-slate-500">
                💡 <strong class="text-emerald-400">Har "Add Image" button par click karein</strong> — 1 image select karein — phir dobara "Add Image" se doosri. Saari images upload hongi.
            </div>

            {{-- File count --}}
            <div id="fileCount" class="text-xs text-emerald-400 font-bold mt-2 hidden"></div>
        </div>
    </div>

    {{-- Right: Sidebar --}}
    <div class="space-y-6">
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Status</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Availability</label>
                    <select name="status" required class="block w-full px-3 py-2.5 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                        <option value="available" class="bg-[#0f0d14] text-white" {{ old('status', $product->status ?? 'available') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="reserved" class="bg-[#0f0d14] text-white" {{ old('status', $product->status ?? '') == 'reserved' ? 'selected' : '' }}>Reserved</option>
                        <option value="sold" class="bg-[#0f0d14] text-white" {{ old('status', $product->status ?? '') == 'sold' ? 'selected' : '' }}>Sold</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 1) }}" required min="0"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-violet-500 focus:ring-violet-500/30">
                    <span class="text-sm text-slate-300">Featured on homepage</span>
                </label>
            </div>
        </div>

        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                {{ $product ? 'Update Product' : 'Create Product' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                Cancel
            </a>
        </div>
    </div>
</div>

<script>
    // ===== Searchable Dropdown =====
    document.querySelectorAll('.searchable-dropdown').forEach(function(dropdown) {
        const trigger = dropdown.querySelector('.dropdown-trigger');
        const menu = dropdown.querySelector('.dropdown-menu');
        const searchInput = dropdown.querySelector('.dropdown-search');
        const options = dropdown.querySelectorAll('.dropdown-option');
        const hiddenInput = dropdown.querySelector('.dropdown-hidden-input');
        const label = dropdown.querySelector('.dropdown-label');
        const noResults = dropdown.querySelector('.no-results');
        const arrow = trigger.querySelector('svg');

        if (!trigger) return;

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.dropdown-trigger svg').forEach(s => s.style.transform = '');

            if (isHidden) {
                menu.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
                searchInput.focus();
            } else {
                menu.classList.add('hidden');
                arrow.style.transform = '';
            }
        });

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();
                let visibleCount = 0;
                options.forEach(opt => {
                    const searchData = opt.dataset.search || '';
                    if (term === '' || searchData.includes(term)) {
                        opt.style.display = '';
                        visibleCount++;
                    } else {
                        opt.style.display = 'none';
                    }
                });
                if (visibleCount === 0) noResults.classList.remove('hidden');
                else noResults.classList.add('hidden');
            });
        }

        options.forEach(opt => {
            opt.addEventListener('click', function() {
                hiddenInput.value = this.dataset.id;
                label.textContent = this.dataset.name;
                if (this.dataset.id === '') {
                    label.classList.add('text-slate-400');
                    label.classList.remove('text-white');
                } else {
                    label.classList.add('text-white');
                    label.classList.remove('text-slate-400');
                }
                menu.classList.add('hidden');
                arrow.style.transform = '';
            });
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                menu.classList.add('hidden');
                arrow.style.transform = '';
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                menu.classList.add('hidden');
                arrow.style.transform = '';
            }
        });
    });

    // ===== CUSTOM MULTI-IMAGE PICKER =====
    const uploadedFiles = []; // Store File objects
    const actualInput = document.getElementById('imageUploadInput');
    const singleInput = document.getElementById('singleImageInput');
    const pickerContainer = document.getElementById('imagePickerContainer');
    const fileCount = document.getElementById('fileCount');

    // Track which slot is being filled
    let currentSlot = null;

    function addNewImageSlot() {
        // Trigger single file picker
        currentSlot = null;
        singleInput.value = '';
        singleInput.click();
    }

    singleInput.addEventListener('change', function() {
        const file = this.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        // Add to array
        const newIndex = uploadedFiles.length;
        uploadedFiles.push(file);

        // Add preview card to container
        const reader = new FileReader();
        reader.onload = function(e) {
            // Create preview card
            const card = document.createElement('div');
            card.className = 'relative aspect-square rounded-xl overflow-hidden border-2 border-emerald-500/50 bg-white/[0.02] group';
            card.dataset.fileIndex = newIndex;
            card.innerHTML =
                '<img src="' + e.target.result + '" class="w-full h-full object-cover">' +
                '<span class="absolute top-1 left-1 bg-emerald-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">NEW #' + (newIndex + 1) + '</span>' +
                '<button type="button" onclick="removeFile(' + newIndex + ', this)" class="absolute top-1 right-1 bg-red-500/90 hover:bg-red-500 rounded-full p-1 text-white transition">' +
                    '<svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' +
                '</button>' +
                '<div class="absolute bottom-1 left-1 bg-black/70 text-white text-[8px] px-1 rounded">' + (file.size / 1024).toFixed(0) + 'KB</div>';

            // Insert BEFORE the "Add Image" button (last child)
            const addBtn = pickerContainer.lastElementChild;
            pickerContainer.insertBefore(card, addBtn);
        };
        reader.readAsDataURL(file);

        // Update actual file input (for form submission)
        updateActualInput();

        // Update count
        updateFileCount();
    });

    function removeFile(index, btn) {
        uploadedFiles.splice(index, 1);
        btn.closest('.relative').remove();
        updateActualInput();
        updateFileCount();

        // Re-number remaining
        pickerContainer.querySelectorAll('[data-file-index]').forEach(function(card) {
            const newIdx = uploadedFiles.findIndex(f => f === card._file);
            const badge = card.querySelector('span');
            if (badge && card.dataset.fileIndex) {
                badge.textContent = 'NEW #' + (parseInt(card.dataset.fileIndex) + 1);
            }
        });
    }

    function updateActualInput() {
        // Create new DataTransfer to set files
        const dt = new DataTransfer();
        uploadedFiles.forEach(function(file) {
            dt.items.add(file);
        });
        actualInput.files = dt.files;
    }

    function updateFileCount() {
        if (!fileCount) return;
        if (uploadedFiles.length > 0) {
            fileCount.classList.remove('hidden');
            fileCount.textContent = '✅ ' + uploadedFiles.length + ' image(s) ready to upload';
        } else {
            fileCount.classList.add('hidden');
        }
    }
</script>