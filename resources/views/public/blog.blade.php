@extends('layouts.public')

@section('title', 'Blog — ' . $storeName)
@section('meta_description', 'Diecast collectors ke liye tips, guides aur kahaniyan.')

@section('content')

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="text-center">
            <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-red-600">Our Blog</div>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl">News & Guides</h1>
            <p class="mx-auto mt-2 max-w-2xl text-neutral-500">Tips, stories & insights for diecast collectors</p>
        </div>

        {{-- Search & tags --}}
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('blog.index') }}" class="min-w-[220px] flex-1">
                @if(request('tag'))<input type="hidden" name="tag" value="{{ request('tag') }}">@endif
                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Posts search karen..."
                           class="w-full rounded-full border-2 border-neutral-200 bg-white py-3 pl-12 pr-4 text-sm text-neutral-900 placeholder-neutral-400 shadow-sm focus:border-red-500 focus:outline-none">
                </div>
            </form>

            @if($allTags->count() > 0)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('blog.index') }}" class="rounded-full border-2 px-3.5 py-1.5 text-xs font-bold transition {{ ! request('tag') ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900' }}">All</a>
                    @foreach($allTags as $tag)
                        <a href="{{ route('blog.index', ['tag' => $tag]) }}" class="rounded-full border-2 px-3.5 py-1.5 text-xs font-bold transition {{ request('tag') === $tag ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-900' }}">#{{ $tag }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Featured post --}}
        @if($featuredPost && ! request('tag') && ! request('search'))
            <a href="{{ route('blog.show', $featuredPost->slug) }}" class="group mt-8 block overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-sm transition hover:border-red-300 hover:shadow-md">
                <div class="grid md:grid-cols-2">
                    <div class="aspect-video overflow-hidden bg-neutral-100 md:aspect-auto md:h-full">
                        @if($featuredPost->cover_image_url)
                            <img src="{{ $featuredPost->cover_image_url }}" alt="{{ $featuredPost->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center">
                                <svg class="h-20 w-20 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center p-6 sm:p-10">
                        <span class="w-fit rounded-full bg-red-600 px-3 py-1 text-[11px] font-black uppercase tracking-wide text-white">Featured</span>
                        <h2 class="mt-4 text-2xl font-black tracking-tight text-neutral-900 group-hover:text-red-700 sm:text-3xl">{{ $featuredPost->title }}</h2>
                        <p class="mt-3 line-clamp-3 text-neutral-500">{{ $featuredPost->excerpt ?: Str::limit(strip_tags($featuredPost->content), 200) }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-2 text-xs text-neutral-500">
                            <span class="font-semibold text-neutral-700">{{ $featuredPost->author }}</span>
                            <span>·</span>
                            <span>{{ $featuredPost->published_at?->format('d M Y') }}</span>
                            <span>·</span>
                            <span>{{ $featuredPost->reading_time }} min read</span>
                        </div>
                    </div>
                </div>
            </a>
        @endif

        {{-- Posts grid --}}
        <div class="mt-8 grid gap-4 sm:gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                @if($post->id !== $featuredPost?->id || request('tag') || request('search'))
                    <a href="{{ route('blog.show', $post->slug) }}" class="group overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition hover:border-red-300 hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-neutral-100">
                            @if($post->cover_image_url)
                                <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <svg class="h-12 w-12 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            @if(count($post->tags_array) > 0)
                                <div class="mb-2 flex flex-wrap gap-1.5">
                                    @foreach(array_slice($post->tags_array, 0, 2) as $tag)
                                        <span class="rounded bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-600">#{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <h3 class="line-clamp-2 font-bold text-neutral-900 group-hover:text-red-700">{{ $post->title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm text-neutral-500">{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-neutral-100 pt-3 text-[11px] text-neutral-500">
                                <span>{{ $post->published_at?->format('d M Y') }}</span>
                                <span>{{ $post->reading_time }} min read</span>
                            </div>
                        </div>
                    </a>
                @endif
            @empty
                <div class="col-span-full rounded-2xl border border-neutral-200 bg-white p-12 text-center shadow-sm">
                    <h3 class="text-lg font-bold text-neutral-900">Abhi koi post nahi hai</h3>
                    <p class="mt-1 text-sm text-neutral-500">Jald nayi posts ayengi — tab tak shop dekhen.</p>
                    <a href="{{ route('shop.index') }}" class="mt-5 inline-flex rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-red-700">Shop Dekhen</a>
                </div>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </section>

@endsection
