<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Blog Posts</h2>
                <p class="text-xs text-slate-500">Manage news, articles & guides</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Post
            </a>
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
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Published</div>
            <div class="mt-1 text-xl font-black text-emerald-400">{{ $stats['published'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Drafts</div>
            <div class="mt-1 text-xl font-black text-amber-400">{{ $stats['drafts'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Featured</div>
            <div class="mt-1 text-xl font-black text-cyan-400">{{ $stats['featured'] }}</div>
        </div>
        <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Views</div>
            <div class="mt-1 text-xl font-black text-red-400">{{ number_format($stats['total_views']) }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
            class="flex-1 min-w-[200px] px-3 py-2 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
        <select name="status" class="px-3 py-2 text-sm bg-[#0f0d14] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
            <option value="">All Status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Drafts</option>
            <option value="featured" @selected(request('status') === 'featured')>Featured</option>
        </select>
        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-white/[0.06] border border-white/10 rounded-lg hover:bg-white/[0.1] transition">Filter</button>
    </form>

    {{-- Posts --}}
    <div class="space-y-3">
        @forelse($posts as $post)
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-5 hover:border-violet-500/30 transition">
            <div class="flex items-start gap-4 flex-wrap">
                <div class="h-16 w-24 rounded-lg bg-white/[0.04] overflow-hidden flex-shrink-0">
                    @if($post->cover_image)
                        <img src="{{ asset('storage/' . $post->cover_image) }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center">
                            <svg class="h-6 w-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-lg font-bold text-white truncate">{{ $post->title }}</h3>
                        @if($post->is_published)
                            <span class="rounded-md bg-emerald-500/20 px-2 py-0.5 text-[10px] font-bold text-emerald-400">PUBLISHED</span>
                        @else
                            <span class="rounded-md bg-amber-500/20 px-2 py-0.5 text-[10px] font-bold text-amber-400">DRAFT</span>
                        @endif
                        @if($post->is_featured)
                            <span class="rounded-md bg-cyan-500/20 px-2 py-0.5 text-[10px] font-bold text-cyan-400">★ FEATURED</span>
                        @endif
                    </div>
                    <div class="mt-1 flex flex-wrap gap-4 text-xs text-slate-500">
                        <span>📅 {{ $post->published_at?->format('d M Y') ?? 'Not published' }}</span>
                        <span>⏱️ {{ $post->reading_time }} min read</span>
                        <span>👁️ {{ $post->views_count }} views</span>
                        <span>🏷️ {{ count($post->tags_array) }} tags</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    @if($post->is_published)
                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="rounded-lg bg-white/[0.04] p-2 text-slate-400 hover:text-cyan-400 hover:bg-cyan-500/10 transition" title="View">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
                    @endif
                    <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-lg bg-white/[0.04] p-2 text-slate-400 hover:text-violet-400 hover:bg-violet-500/10 transition" title="Edit">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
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
            <h3 class="text-lg font-bold text-white mb-2">No posts yet</h3>
            <p class="text-sm text-slate-500 mb-4">Create your first blog post</p>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-2 text-sm font-bold text-white">
                Create Post
            </a>
        </div>
        @endforelse
    </div>

    @if($posts->hasPages())
    <div class="mt-6">{{ $posts->links() }}</div>
    @endif
</x-app-layout>