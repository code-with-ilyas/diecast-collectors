<section x-data="{
        preview: null,
        fileName: '',
        pick(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => this.preview = e.target.result;
            reader.readAsDataURL(file);
        }
    }">
    <header>
        <h2 class="text-base font-bold text-white">Profile Photo</h2>
        <p class="mt-1 text-sm text-slate-400">Apni photo lagayen — ye admin panel ke header aur sidebar mein dikhegi. JPG, PNG ya WebP, zyada se zyada 10MB.</p>
    </header>

    <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-center">
        {{-- Live preview: nayi photo chuni ho to woh, warna maujooda photo / initials --}}
        <div class="relative shrink-0">
            <template x-if="preview">
                <img :src="preview" alt="Photo preview" class="h-24 w-24 rounded-full object-cover ring-2 ring-red-500/60">
            </template>
            <template x-if="!preview">
                <span>
                    <x-user-avatar :user="$user" size="h-24 w-24 text-2xl" />
                </span>
            </template>
            <span x-show="preview" x-cloak class="absolute -bottom-2 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-red-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">Preview</span>
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <form method="post" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
                @csrf

                <label for="avatar" class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-white/15 bg-white/[0.04] px-4 py-2.5 text-sm font-semibold text-white transition hover:border-red-500/50 hover:bg-white/[0.07]">
                    <svg class="h-4 w-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Photo Chunen
                </label>
                <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp,image/bmp,image/gif" class="hidden" x-on:change="pick($event)">

                <span x-show="fileName" x-cloak x-text="fileName" class="max-w-full truncate text-xs text-slate-400"></span>

                {{-- Button hamesha enabled rakho: preview sirf dikhawa hai, photo
                     save hona JS par munhasir nahi hona chahiye. Photo na chuni ho
                     to server saaf error de deta hai. --}}
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:bg-red-500">
                    Photo Save Karen
                </button>
            </form>

            @if ($errors->has('avatar'))
                <div class="rounded-lg border border-red-500/50 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-300">
                    @foreach ($errors->get('avatar') as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            @if ($user->avatar)
                <form method="post" action="{{ route('profile.avatar.destroy') }}">
                    @csrf
                    @method('delete')
                    <button type="submit" class="text-sm font-medium text-slate-400 underline-offset-2 transition hover:text-red-400 hover:underline">
                        Maujooda photo hatayen
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>
