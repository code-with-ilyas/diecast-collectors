<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            if ($request->status === 'published') $query->where('is_published', true);
            if ($request->status === 'draft') $query->where('is_published', false);
            if ($request->status === 'featured') $query->where('is_featured', true);
        }

        $posts = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Post::count(),
            'published' => Post::where('is_published', true)->count(),
            'drafts' => Post::where('is_published', false)->count(),
            'featured' => Post::where('is_featured', true)->count(),
            'total_views' => Post::sum('views_count'),
        ];

        return view('admin.posts.index', compact('posts', 'stats'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'tags' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Post::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['author'] = auth()->user()->name ?? 'Faizan';

        if ($validated['is_published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Upload cover image
        if ($request->hasFile('cover_image')) {
            $destinationPath = public_path('storage/posts');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);
            $validated['cover_image'] = 'posts/' . $filename;
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', '✅ Post created successfully!');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'tags' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($post->title !== $validated['title']) {
            $newSlug = Str::slug($validated['title']);
            $originalSlug = $newSlug;
            $counter = 1;
            while (Post::where('slug', $newSlug)->where('id', '!=', $post->id)->exists()) {
                $newSlug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $newSlug;
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['is_published'] && !$post->published_at && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Upload new cover
        if ($request->hasFile('cover_image')) {
            $destinationPath = public_path('storage/posts');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $filename);

            if ($post->cover_image && file_exists(public_path('storage/' . $post->cover_image))) {
                unlink(public_path('storage/' . $post->cover_image));
            }
            $validated['cover_image'] = 'posts/' . $filename;
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', '✅ Post updated!');
    }

    public function destroy(Post $post)
    {
        if ($post->cover_image && file_exists(public_path('storage/' . $post->cover_image))) {
            unlink(public_path('storage/' . $post->cover_image));
        }
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', '✅ Post deleted!');
    }
}