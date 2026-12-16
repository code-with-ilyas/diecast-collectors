{{-- Brand form — create aur edit dono mein istemal hota hai --}}
<div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6 space-y-5">
    {{-- Name --}}
    <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-[0.15em] text-slate-400 mb-2">Brand Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $brand->name ?? '') }}" required
            placeholder="Masalan: Hot Wheels, Tomica, Matchbox"
            class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">
        @if($brand)
            <p class="mt-1.5 text-[11px] text-slate-500">Slug: <span class="font-mono">{{ $brand->slug }}</span> (shop filter link isi se banta hai)</p>
        @endif
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="block text-xs font-bold uppercase tracking-[0.15em] text-slate-400 mb-2">Description</label>
        <textarea id="description" name="description" rows="3"
            placeholder="Brand ke baray mein mukhtasar tafseel (optional)"
            class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        {{-- Sort order --}}
        <div>
            <label for="sort_order" class="block text-xs font-bold uppercase tracking-[0.15em] text-slate-400 mb-2">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $brand->sort_order ?? 0) }}" min="0"
                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">
        </div>

        {{-- Active --}}
        <div class="flex items-end pb-1">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active ?? true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-violet-500 focus:ring-violet-500/30">
                <span class="text-sm text-slate-300">Active (shop par dikhega)</span>
            </label>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3 pt-2 border-t border-white/[0.06]">
        <button type="submit" class="rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
            {{ $brand ? 'Update Brand' : 'Create Brand' }}
        </button>
        <a href="{{ route('admin.brands.index') }}" class="rounded-lg bg-white/[0.06] px-5 py-2.5 text-sm font-semibold text-slate-300 hover:bg-white/[0.1] transition">
            Cancel
        </a>
    </div>
</div>
