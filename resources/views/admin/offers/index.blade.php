<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Offers Management</h2>
                <p class="text-xs text-slate-500">Create, manage & track promotional offers</p>
            </div>
            <a href="{{ route('admin.offers.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Offer
            </a>
        </div>
    </x-slot>

    <style>
        .dark-select {
            color-scheme: dark;
            background-color: #0f0d14;
            color: #ffffff;
        }
        .dark-select option {
            background-color: #0f0d14 !important;
            color: #ffffff !important;
            padding: 8px 12px;
        }
        .dark-select option:checked,
        .dark-select option:hover {
            background-color: #1a1820 !important;
            color: #22d3ee !important;
        }
    </style>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
        {{ $errors->first() }}
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Offers</div>
            <div class="mt-1 text-xl font-black text-violet-400">{{ $stats['total'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Live Now</div>
            <div class="mt-1 text-xl font-black text-emerald-400">{{ $stats['live'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Items</div>
            <div class="mt-1 text-xl font-black text-cyan-400">{{ $stats['items_total'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Items Sold</div>
            <div class="mt-1 text-xl font-black text-amber-400">{{ $stats['items_sold'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Offer Revenue</div>
            <div class="mt-1 text-xl font-black text-red-400">Rs {{ number_format($stats['revenue']) }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search offers..."
            class="flex-1 min-w-[200px] px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
        <select name="status" class="dark-select px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-white/[0.06] border border-white/10 rounded-lg hover:bg-white/[0.1] transition">Filter</button>
    </form>

    {{-- List --}}
    <div class="space-y-3">
        @forelse($offers as $offer)
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5 hover:border-violet-500/30 transition">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-lg font-bold text-white truncate">{{ $offer->title }}</h3>
                        <span class="rounded-md bg-{{ $offer->status_color }}-500/20 px-2 py-0.5 text-[10px] font-bold text-{{ $offer->status_color }}-400 uppercase">
                            {{ $offer->status_label }}
                        </span>
                        @if($offer->is_featured)
                        <span class="rounded-md bg-amber-500/20 px-2 py-0.5 text-[10px] font-bold text-amber-400">★ FEATURED</span>
                        @endif
                        @if($offer->badge_text)
                        <span class="rounded-md bg-white/[0.06] px-2 py-0.5 text-[10px] font-bold text-slate-400">{{ $offer->badge_text }}</span>
                        @endif
                    </div>
                    @if($offer->description)
                    <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $offer->description }}</p>
                    @endif
                    <div class="mt-3 flex flex-wrap gap-4 text-xs">
                        <span class="text-slate-500">Items: <span class="font-bold text-white">{{ $offer->items_count }}</span></span>
                        <span class="text-slate-500">Available: <span class="font-bold text-emerald-400">{{ $offer->available_count }}</span></span>
                        <span class="text-slate-500">Sold: <span class="font-bold text-amber-400">{{ $offer->sold_count }}</span></span>
                        @if($offer->starts_at || $offer->ends_at)
                        <span class="text-slate-500">
                            {{ $offer->starts_at?->format('d M') ?? '∞' }} → {{ $offer->ends_at?->format('d M') ?? '∞' }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    {{-- ✅ View link (public offer page) --}}
                    

                    {{-- ✅ Edit --}}
                    <a href="{{ route('admin.offers.edit', $offer) }}"
                        class="rounded-lg bg-white/[0.04] p-2 text-slate-400 hover:text-white hover:bg-white/[0.08] transition" title="Edit">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>

                    {{-- ✅ Delete --}}
                    <form method="POST" action="{{ route('admin.offers.destroy', $offer) }}" onsubmit="return confirm('Delete this offer? Sab items bhi delete ho jayenge.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-500/10 p-2 text-red-400 hover:bg-red-500/20 transition" title="Delete">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-12 text-center">
            <svg class="h-16 w-16 mx-auto text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <h3 class="text-lg font-bold text-white mb-2">No offers yet</h3>
            <p class="text-sm text-slate-500 mb-4">Create your first offer to boost sales</p>
            <a href="{{ route('admin.offers.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white">
                Create First Offer
            </a>
        </div>
        @endforelse
    </div>

    @if($offers->hasPages())
    <div class="mt-6">{{ $offers->links() }}</div>
    @endif
</x-app-layout>