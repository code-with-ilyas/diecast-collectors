@extends('layouts.public')

@section('title', $post->seo_title . ' — ' . $storeName)
@section('meta_description', $post->seo_description)
@section('og_type', 'article')
@section('og_title', $post->seo_title)
@section('og_description', $post->seo_description)

@section('og_extra')
    @if($post->cover_image_url)
        <meta property="og:image" content="{{ $post->cover_image_url }}">
    @endif
    <meta property="og:url" content="{{ route('blog.show', $post->slug) }}">
@endsection

@push('styles')
<style>
    .article-body { color: #262626; line-height: 1.8; font-size: 1.05rem; }
    .article-body p { margin-bottom: 1.1rem; }
    .article-body h2 { font-size: 1.6rem; font-weight: 800; color: #171717; margin: 2rem 0 0.75rem; }
    .article-body h3 { font-size: 1.3rem; font-weight: 800; color: #171717; margin: 1.6rem 0 0.6rem; }
    .article-body a { color: #dc2626; text-decoration: underline; }
    .article-body strong { color: #171717; }
    .article-body ul, .article-body ol { margin: 0 0 1.1rem 1.4rem; }
    .article-body ul { list-style: disc; }
    .article-body ol { list-style: decimal; }
    .article-body li { margin-bottom: 0.4rem; }
    .article-body img { border-radius: 0.9rem; border: 1px solid #e5e5e5; max-width: 100%; height: auto; margin: 1.2rem 0; }
    .article-body blockquote { border-left: 4px solid #dc2626; padding-left: 1rem; color: #525252; font-style: italic; margin: 1.2rem 0; }
</style>
@endpush

@section('content')

    <article class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <a href="{{ route('blog.index') }}" class="text-sm font-bold text-red-600 hover:text-red-700">← Tamam Posts</a>

        @if($post->cover_image_url)
            <div class="mt-5 aspect-video overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-sm">
                <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
            </div>
        @endif

        @if(count($post->tags_array) > 0)
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach($post->tags_array as $tag)
                    <a href="{{ route('blog.index', ['tag' => $tag]) }}" class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-600 transition hover:bg-red-100">#{{ $tag }}</a>
                @endforeach
            </div>
        @endif

        <h1 class="mt-4 text-3xl font-black tracking-tight text-neutral-900 sm:text-4xl lg:text-5xl">{{ $post->title }}</h1>

        <div class="mt-6 flex flex-wrap items-center gap-3 border-b border-neutral-200 pb-6 text-sm text-neutral-500">
            <span class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">{{ strtoupper(substr($post->author, 0, 1)) }}</span>
                <span class="font-semibold text-neutral-900">{{ $post->author }}</span>
            </span>
            <span>·</span>
            <span>{{ $post->published_at?->format('d M Y') }}</span>
            <span>·</span>
            <span>{{ $post->reading_time }} min read</span>
            <span>·</span>
            <span>{{ number_format($post->views_count) }} views</span>
        </div>

        <div class="article-body mt-8">
            {!! $post->content !!}
        </div>

        {{-- Share --}}
        <div class="mt-12 border-t border-neutral-200 pt-8">
            <div class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Ye post share karen</div>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-green-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-green-600">
                    <x-public.whatsapp-icon class="h-4 w-4" /> WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-neutral-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-red-600">
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full border-2 border-neutral-900 bg-white px-4 py-2 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">
                    Twitter / X
                </a>
            </div>
        </div>

        {{-- Related --}}
        @if($relatedPosts->count() > 0)
            <div class="mt-14">
                <h2 class="text-2xl font-black tracking-tight text-neutral-900">Related Posts</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-3">
                    @foreach($relatedPosts as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition hover:border-red-300 hover:shadow-md">
                            <div class="aspect-video overflow-hidden bg-neutral-100">
                                @if($related->cover_image_url)
                                    <img src="{{ $related->cover_image_url }}" alt="{{ $related->title }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <svg class="h-10 w-10 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <div class="text-[11px] text-neutral-500">{{ $related->published_at?->format('d M Y') }}</div>
                                <h3 class="mt-1 line-clamp-2 text-sm font-bold text-neutral-900 group-hover:text-red-700">{{ $related->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-12 text-center">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-neutral-900 bg-white px-6 py-3 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white">← Blog Par Wapas</a>
        </div>
    </article>

@endsection
