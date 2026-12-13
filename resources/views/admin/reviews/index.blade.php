<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Customer Reviews</h2>
                <p class="text-xs text-slate-500">Approve, reject, feature customer reviews</p>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total</div>
            <div class="mt-1 text-xl font-black text-violet-400">{{ $stats['total'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Pending</div>
            <div class="mt-1 text-xl font-black text-amber-400">{{ $stats['pending'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Approved</div>
            <div class="mt-1 text-xl font-black text-emerald-400">{{ $stats['approved'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Featured</div>
            <div class="mt-1 text-xl font-black text-cyan-400">{{ $stats['featured'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Avg Rating</div>
            <div class="mt-1 text-xl font-black text-amber-400">⭐ {{ $stats['avg_rating'] }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or message..."
            class="flex-1 min-w-[200px] px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
        <select name="status" class="px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50" style="color-scheme:dark;">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            <option value="featured" @selected(request('status') === 'featured')>Featured</option>
        </select>
        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-white/[0.06] border border-white/10 rounded-lg hover:bg-white/[0.1] transition">Filter</button>
    </form>

    {{-- Reviews List --}}
    <div class="space-y-3">
        @forelse($reviews as $review)
        <div class="rounded-2xl border {{ $review->is_approved ? 'border-emerald-500/20 bg-emerald-500/[0.02]' : 'border-amber-500/20 bg-amber-500/[0.02]' }} p-5">
            <div class="flex items-start justify-between gap-4 flex-wrap mb-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-cyan-500 text-white font-bold">
                        {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-white">{{ $review->customer_name }}</div>
                        <div class="text-xs text-slate-500">
                            {{ $review->customer_city ?? '—' }}
                            @if($review->product)
                            · <span class="text-violet-400">{{ $review->product->name }}</span>
                            @else
                            · <span class="text-slate-400">General</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-1">
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-[10px] text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <p class="text-sm text-slate-300 leading-relaxed">{{ $review->message }}</p>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                @if($review->is_approved)
                <span class="rounded-md bg-emerald-500/20 px-2 py-0.5 text-[10px] font-bold text-emerald-400">✓ APPROVED</span>
                @else
                <span class="rounded-md bg-amber-500/20 px-2 py-0.5 text-[10px] font-bold text-amber-400">⏳ PENDING</span>
                @endif

                @if($review->is_featured)
                <span class="rounded-md bg-cyan-500/20 px-2 py-0.5 text-[10px] font-bold text-cyan-400">★ FEATURED</span>
                @endif

                <div class="ml-auto flex gap-2">
                    @if(!$review->is_approved)
                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-400 hover:bg-emerald-500/20 transition">Approve</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400 hover:bg-amber-500/20 transition">Reject</button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('admin.reviews.feature', $review) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg bg-cyan-500/10 px-3 py-1.5 text-xs font-bold text-cyan-400 hover:bg-cyan-500/20 transition">
                            {{ $review->is_featured ? 'Unfeature' : 'Feature' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-500/10 p-1.5 text-red-400 hover:bg-red-500/20 transition">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-12 text-center">
            <div class="text-5xl mb-4">💬</div>
            <h3 class="text-lg font-bold text-white mb-2">No reviews yet</h3>
            <p class="text-sm text-slate-500">Customer reviews will appear here once submitted.</p>
        </div>
        @endforelse
    </div>

    @if($reviews->hasPages())
    <div class="mt-6">{{ $reviews->links() }}</div>
    @endif
</x-app-layout>