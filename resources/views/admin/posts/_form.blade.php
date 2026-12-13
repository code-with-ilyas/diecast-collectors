<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Basic Info --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                Post Content
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Excerpt (Short Summary)</label>
                    <textarea name="excerpt" rows="2" maxlength="500"
                        placeholder="Brief summary shown on listing page..."
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Content *</label>
                    <textarea name="content" id="content-editor" rows="15" required
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 font-mono">{{ old('content', $post->content ?? '') }}</textarea>
                    <p class="text-[10px] text-slate-500 mt-1">HTML allowed (headings, bold, links, lists, images)</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Tags (comma separated)</label>
                    <input type="text" name="tags" value="{{ old('tags', $post->tags ?? '') }}" placeholder="hot-wheels, collecting, tips"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-violet-500/50">
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">2</span>
                SEO Settings (Optional)
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}" maxlength="255"
                        placeholder="Leave empty to use post title"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Meta Description</label>
                    <textarea name="meta_description" rows="2" maxlength="500"
                        placeholder="Leave empty to use excerpt"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="space-y-6">
        {{-- Status --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Status</h3>
            <div class="space-y-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published ?? false))
                        class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-emerald-500 focus:ring-emerald-500/30">
                    <span class="text-sm text-slate-300">Publish immediately</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured ?? false))
                        class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-cyan-500 focus:ring-cyan-500/30">
                    <span class="text-sm text-slate-300">Feature on blog homepage</span>
                </label>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Publish Date</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
                        class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50 [color-scheme:dark]">
                    <p class="text-[10px] text-slate-500 mt-1">Empty = now when publishing</p>
                </div>
            </div>
        </div>

        {{-- Cover Image --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <h3 class="text-sm font-bold text-white mb-4">Cover Image</h3>

            @if($post && $post->cover_image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $post->cover_image) }}" class="w-full rounded-lg border border-white/10">
            </div>
            @endif

            <input type="file" name="cover_image" accept="image/*"
                class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-500/20 file:text-violet-400 hover:file:bg-violet-500/30 file:cursor-pointer">
            <p class="text-[10px] text-slate-500 mt-2">Recommended: 1200×630px, max 5MB</p>
        </div>

        {{-- Actions --}}
        <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                {{ $post ? 'Update Post' : 'Create Post' }}
            </button>
            <a href="{{ route('admin.posts.index') }}" class="mt-2 block w-full text-center rounded-xl border border-white/10 bg-white/[0.02] px-4 py-3 text-sm font-semibold text-slate-400 hover:bg-white/[0.06] transition">
                Cancel
            </a>
        </div>
    </div>
</div>