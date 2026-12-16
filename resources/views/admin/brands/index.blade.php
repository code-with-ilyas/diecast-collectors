<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Brands</h2>
                <p class="text-xs text-slate-500">Manage product brands</p>
            </div>
            <a href="{{ route('admin.brands.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Brand
            </a>
        </div>
    </x-slot>

    {{-- Success message --}}
    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
        ❌ {{ session('error') }}
    </div>
    @endif

    {{-- Filters --}}
    <div class="mb-4 rounded-2xl border border-white/[0.08] bg-white/[0.02] p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            {{-- Search --}}
            <div class="sm:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search brands by name..."
                    class="block w-full pl-9 pr-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            {{-- Status Filter --}}
            <div>
                <select name="status" class="block w-full px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                    <option value="" class="bg-[#0f0d14] text-slate-400">All Status</option>
                    <option value="active" class="bg-[#0f0d14] text-white" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" class="bg-[#0f0d14] text-white" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-600 transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.brands.index') }}" class="rounded-lg bg-white/[0.06] px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/[0.1] transition">
                    Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Brands Grid --}}
    @if($brands->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($brands as $brand)
        <div class="group rounded-2xl border border-white/[0.08] bg-gradient-to-b from-white/[0.04] to-white/[0.01] p-5 hover:border-violet-500/40 transition-all">
            {{-- Header --}}
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500/20 to-cyan-500/20 border border-violet-500/20">
                        <svg class="h-6 w-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <div class="font-bold text-white">{{ $brand->name }}</div>
                        <div class="text-[10px] text-slate-500 font-mono">{{ $brand->slug }}</div>
                    </div>
                </div>
                @if($brand->is_active)
                    <span class="inline-flex rounded-md bg-emerald-500/20 px-2 py-0.5 text-[10px] font-bold text-emerald-400 border border-emerald-500/30">ACTIVE</span>
                @else
                    <span class="inline-flex rounded-md bg-red-500/20 px-2 py-0.5 text-[10px] font-bold text-red-400 border border-red-500/30">INACTIVE</span>
                @endif
            </div>

            {{-- Description --}}
            @if($brand->description)
                <p class="text-xs text-slate-400 mb-3 line-clamp-2">{{ $brand->description }}</p>
            @endif

            {{-- Stats --}}
            <div class="flex items-center justify-between pt-3 border-t border-white/[0.06]">
                <div>
                    <div class="text-xs text-slate-500">Products</div>
                    <div class="text-lg font-black text-cyan-400">{{ $brand->products_count }}</div>
                </div>
                <div class="flex gap-1">
                    <a href="{{ route('admin.brands.show', $brand) }}" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-cyan-500/20 hover:text-cyan-400 transition" title="View">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
                    <a href="{{ route('admin.brands.edit', $brand) }}" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-violet-500/20 hover:text-violet-400 transition" title="Edit">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Delete this brand?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-white/[0.06] p-1.5 text-slate-400 hover:bg-red-500/20 hover:text-red-400 transition" title="Delete">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($brands->hasPages())
    <div class="mt-6">
        {{ $brands->links() }}
    </div>
    @endif
    @else
    {{-- Empty state --}}
    <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-12 text-center">
        <svg class="h-16 w-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        <div class="text-slate-400 font-semibold mb-2">
            @if(request()->hasAny(['search', 'status']))
                No brands match your search
            @else
                No brands found
            @endif
        </div>
        <a href="{{ route('admin.brands.create') }}" class="inline-flex items-center gap-2 text-sm text-violet-400 hover:text-violet-300">
            {{ request()->hasAny(['search', 'status']) ? 'Clear filters and create new' : 'Create your first brand' }} →
        </a>
    </div>
    @endif
</x-app-layout>
