<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog — {{ config('app.name', 'Diecast Collectors By Faizan') }}</title>
    <meta name="description" content="Tips, guides and news for diecast collectors.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#08070d] text-slate-100 font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-cyan-400">
                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                    </div>
                    <span class="text-base font-bold">DIECAST<span class="text-violet-400">·</span>COLLECTORS</span>
                </a>
                <div class="flex gap-2">
                    <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Home</a>
                    <a href="{{ route('shop.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-white/[0.04]">Shop</a>
                    <a href="{{ route('blog.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-white bg-white/[0.06]">Blog</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- HEADER --}}
    <section class="py-16 text-center">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-xs font-bold uppercase tracking-[0.25em] text-violet-400 mb-3">Our Blog</div>
            <h1 class="text-4xl sm:text-5xl font-black tracking-tight">News & Guides</h1>
            <p class="mt-3 text-slate-400 max-w-2xl mx-auto">Tips, stories & insights for diecast collectors</p>
        </div>
    </section>

    <section class="pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Search & Tag Filter --}}
            <div class="mb-8 flex flex-wrap gap-2 items-center">
                <form method="GET" class="flex-1 min-w-[250px]">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..."
                            class="w-full pl-10 pr-4 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </form>
                @if($allTags->count() > 0)
                <div class="flex gap-2 flex-wrap">
                    <a href="{{ route('blog.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ !request('tag') ? 'bg-violet-500/20 text-violet-300 border border-violet-500/30' : 'bg-white/[0.04] text-slate-400 hover:bg-white/[0.08]' }}">All</a>
                    @foreach($allTags as $tag)
                    <a href="{{ route('blog.index', ['tag' => $tag]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ request('tag') === $tag ? 'bg-violet-500/20 text-violet-300 border border-violet-500/30' : 'bg-white/[0.04] text-slate-400 hover:bg-white/[0.08]' }}">{{ $tag }}</a>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Featured Post --}}
            @if($featuredPost && !request('tag') && !request('search'))
            <a href="{{ route('blog.show', $featuredPost->slug) }}" class="block mb-12 group rounded-3xl overflow-hidden border border-cyan-500/30 bg-gradient-to-br from-cyan-500/[0.08] to-violet-500/[0.08] hover:border-cyan-400/50 transition">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                    <div class="aspect-video md:aspect-auto md:h-full bg-black/30 overflow-hidden">
                        @if($featuredPost->cover_image)
                            <img src="{{ asset('storage/' . $featuredPost->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <svg class="h-24 w-24 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-8 md:p-10 flex flex-col justify-center">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/20 border border-cyan-400/40 text-[10px] font-black text-cyan-300 uppercase tracking-wider w-fit mb-4">
                            ⭐ Featured
                        </div>
                        <h2 class="text-2xl md:text-3xl font-black text-white group-hover:text-cyan-300 transition">{{ $featuredPost->title }}</h2>
                        <p class="mt-3 text-slate-400 line-clamp-3">{{ $featuredPost->excerpt ?: Str::limit(strip_tags($featuredPost->content), 200) }}</p>
                        <div class="mt-6 flex items-center gap-4 text-xs text-slate-500">
                            <span>{{ $featuredPost->author }}</span>
                            <span>·</span>
                            <span>{{ $featuredPost->published_at?->format('d M Y') }}</span>
                            <span>·</span>
                            <span>⏱️ {{ $featuredPost->reading_time }} min read</span>
                        </div>
                    </div>
                </div>
            </a>
            @endif

            {{-- Posts Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($posts as $post)
                @if($post->id !== $featuredPost?->id || request('tag') || request('search'))
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-2xl overflow-hidden border border-white/[0.08] bg-white/[0.02] hover:border-violet-500/40 hover:-translate-y-1 transition-all duration-300">
                    <div class="aspect-video bg-black/30 overflow-hidden">
                        @if($post->cover_image)
                            <img src="{{ asset('storage/' . $post->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="flex h-full items-center justify-center">
                                <svg class="h-12 w-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        @if($post->tags_array)
                        <div class="flex flex-wrap gap-1 mb-2">
                            @foreach(array_slice($post->tags_array, 0, 2) as $tag)
                            <span class="text-[10px] font-bold text-violet-400 bg-violet-500/10 px-2 py-0.5 rounded">#{{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif
                        <h3 class="text-lg font-bold text-white group-hover:text-violet-300 transition line-clamp-2">{{ $post->title }}</h3>
                        <p class="mt-2 text-sm text-slate-500 line-clamp-2">{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
                        <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $post->published_at?->format('d M Y') }}</span>
                            <span>⏱️ {{ $post->reading_time }} min</span>
                        </div>
                    </div>
                </a>
                @endif
                @empty
                <div class="col-span-3 text-center py-20">
                    <h3 class="text-xl font-bold text-white mb-2">No posts yet</h3>
                    <p class="text-slate-500">Check back soon for new content</p>
                </div>
                @endforelse
            </div>

            @if($posts->hasPages())
            <div class="mt-10">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>

    {{-- WhatsApp Float --}}
    <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-2xl shadow-emerald-500/50 hover:scale-110 transition">
        <svg class="h-7 w-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
    </a>
</body>
</html>