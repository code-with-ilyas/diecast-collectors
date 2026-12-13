<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->latest();

        if ($request->filled('tag')) {
            $query->where('tags', 'like', '%' . $request->tag . '%');
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->paginate(9)->withQueryString();
        $featuredPost = Post::published()->featured()->latest()->first();

        // All unique tags
        $allTags = Post::published()
            ->whereNotNull('tags')
            ->pluck('tags')
            ->flatMap(fn($tags) => array_map('trim', explode(',', $tags)))
            ->filter()
            ->unique()
            ->values();

        $store = $this->storeInfo();

        return view('public.blog', compact('posts', 'featuredPost', 'allTags', 'store'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        // Increment views
        $post->increment('views_count');

        // Related posts (same tags)
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where(function ($q) use ($post) {
                foreach ($post->tags_array as $tag) {
                    $q->orWhere('tags', 'like', '%' . $tag . '%');
                }
            })
            ->latest()
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $relatedPosts = Post::published()
                ->where('id', '!=', $post->id)
                ->latest()
                ->take(3)
                ->get();
        }

        $store = $this->storeInfo();

        return view('public.blog-post', compact('post', 'relatedPosts', 'store'));
    }

    private function storeInfo(): array
    {
        return [
            'whatsapp' => Setting::get('store_whatsapp', '923491583681'),
            'email' => Setting::get('store_email', 'hello@diecastcollectors.pk'),
            'phone' => Setting::get('store_phone', '+92 349 1583681'),
        ];
    }
}