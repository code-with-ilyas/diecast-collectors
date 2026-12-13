<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Main form --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Basic Info --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                Basic Information
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Category Name *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                        placeholder="e.g., JDM Legends, Muscle Cars"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">
                    <p class="text-[10px] text-slate-500 mt-1">Slug auto-generate hoga is naam se</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        placeholder="Short description shown on category card"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">{{ old('description', $category->description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Icon --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                Icon (SVG Path)
            </h3>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">SVG Path Data</label>
                <textarea name="icon" rows="3" placeholder="M18.92 6.01C18.72 5.42..."
                    class="block w-full px-3 py-2.5 text-sm font-mono bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50 focus:ring-2 focus:ring-cyan-500/20">{{ old('icon', $category->icon ?? '') }}</textarea>
                <p class="text-[10px] text-slate-500 mt-1">Heroicons ya custom SVG path. Empty chhor sakte hain.</p>
            </div>
        </div>

        {{-- Image --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-emerald-500/20 text-emerald-400 text-xs font-bold">3</span>
                Category Image
            </h3>

            {{-- Existing image --}}
            @if($category && $category->image)
            <div class="mb-4 flex items-center gap-4">
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-20 w-20 rounded-lg object-cover border border-white/10">
                <div>
                    <div class="text-xs text-slate-400 mb-2">Current image</div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-red-500">
                        <span class="text-xs text-red-400">Remove this image</span>
                    </label>
                </div>
            </div>
            @endif

            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Upload New Image</label>
            <input type="file" name="image" accept="image/*"
                class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-500/20 file:text-violet-400 hover:file:bg-violet-500/30 file:cursor-pointer">
            <p class="text-[10px] text-slate-500 mt-2">Optional. Max 2MB. JPG, PNG, WebP.</p>
        </div>
    </div>

    {{-- Right: Sidebar --}}
    <div class="space-y-6">
        {{-- Settings --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Settings</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                    <p class="text-[10px] text-slate-500 mt-1">Chota number = pehle dikhega</p>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-violet-500 focus:ring-violet-500/30">
                    <span class="text-sm text-slate-300">Active (visible on store)</span>
                </label>
            </div>
        </div>

        {{-- Actions --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                {{ $category ? 'Update Category' : 'Create Category' }}
            </button>
            <a href="{{ route('admin.categories.index') }}" class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                Cancel
            </a>
        </div>
    </div>
</div>