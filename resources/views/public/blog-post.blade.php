<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->seo_title }} — {{ config('app.name') }}</title>
    <meta name="description" content="{{ $post->seo_description }}">
    @if($post->cover_image)
    <meta property="og:image" content="{{ asset('storage/' . $post->cover_image) }}">
    @endif
    <meta property="og:title" content="{{ $post->seo_title }}">
    <meta property="og:description" content="{{ $post->seo_description }}">
    <meta property="og:type" content="article">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#08070d] text-slate-100 font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="text-base font-bold">DIECAST<span class="text-violet-400">·</span>COLLECTORS</a>
            <a href="{{ route('blog.index') }}" class="text-sm text-slate-400 hover:text-white">← All Posts</a>
        </div>
    </nav>

    {{-- ARTICLE --}}
    <article class="py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            {{-- Cover --}}
            @if($post->cover_image)
            <div class="aspect-video rounded-2xl overflow-hidden mb-10">
                <img src="{{ asset('storage/' . $post->cover_image) }}" class="w-full h-full object-cover" alt="{{ $post->title }}">
            </div>
            @endif

            {{-- Meta --}}
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($post->tags_array as $tag)
                <a href="{{ route('blog.index', ['tag' => $tag]) }}" class="text-xs font-bold text-violet-400 bg-violet-500/10 px-3 py-1 rounded-full hover:bg-violet-500/20 transition">#{{ $tag }}</a>
                @endforeach
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white">{{ $post->title }}</h1>

            <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-slate-500 pb-6 border-b border-white/[0.06]">
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-cyan-400 text-white font-bold text-sm">
                        {{ strtoupper(substr($post->author, 0, 1)) }}
                    </div>
                    <span class="text-white font-semibold">{{ $post->author }}</span>
                </div>
                <span>·</span>
                <span>{{ $post->published_at?->format('d M Y') }}</span>
                <span>·</span>
                <span>⏱️ {{ $post->reading_time }} min read</span>
                <span>·</span>
                <span>👁️ {{ $post->views_count }} views</span>
            </div>

            {{-- Content --}}
            <div class="prose prose-invert prose-lg max-w-none mt-8
                prose-headings:text-white prose-headings:font-black
                prose-p:text-slate-300 prose-p:leading-relaxed
                prose-a:text-violet-400 prose-a:no-underline hover:prose-a:underline
                prose-strong:text-white prose-ul:text-slate-300 prose-ol:text-slate-300
                prose-img:rounded-xl prose-img:border prose-img:border-white/10">
                {!! $post->content !!}
            </div>

            {{-- Share --}}
            <div class="mt-12 pt-8 border-t border-white/[0.06]">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Share this post</div>
                <div class="flex flex-wrap gap-2">
                    <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-emerald-500/10 border border-emerald-500/30 px-4 py-2 text-sm font-bold text-emerald-400 hover:bg-emerald-500/20 transition">
                        WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-blue-500/10 border border-blue-500/30 px-4 py-2 text-sm font-bold text-blue-400 hover:bg-blue-500/20 transition">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ url()->current() }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-sky-500/10 border border-sky-500/30 px-4 py-2 text-sm font-bold text-sky-400 hover:bg-sky-500/20 transition">
                        Twitter
                    </a>
                </div>
            </div>

            {{-- Related --}}
            @if($relatedPosts->count() > 0)
            <div class="mt-16">
                <h2 class="text-2xl font-black text-white mb-6">Related Posts</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($relatedPosts as $related)
                    <a href="{{ route('blog.show', $related->slug) }}" class="group rounded-2xl overflow-hidden border border-white/[0.08] bg-white/[0.02] hover:border-violet-500/40 transition">
                        <div class="aspect-video bg-black/30 overflow-hidden">
                            @if($related->cover_image)
                                <img src="{{ asset('storage/' . $related->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="text-xs text-slate-500 mb-1">{{ $related->published_at?->format('d M Y') }}</div>
                            <h3 class="text-sm font-bold text-white group-hover:text-violet-300 transition line-clamp-2">{{ $related->title }}</h3>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </article>

    {{-- Back button --}}
    <div class="text-center pb-16">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white/[0.04] border border-white/10 px-6 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.08] hover:text-white transition">← Back to Blog</a>
    </div>
</body>
</html>