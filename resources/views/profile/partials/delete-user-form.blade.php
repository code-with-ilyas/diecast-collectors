<section x-data="{ open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header>
        <h2 class="text-base font-bold text-red-400">Delete Account</h2>
        <p class="mt-1 text-sm text-slate-400">Account delete hone par tamam data hamesha ke liye khatam ho jayega. Delete karne se pehle zaroori data download kar lein.</p>
    </header>

    <button type="button" x-on:click="open = true"
            class="mt-5 inline-flex items-center gap-2 rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-2.5 text-sm font-bold text-red-400 transition hover:bg-red-500/20 hover:text-red-300">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
        Delete Account
    </button>

    {{-- Confirm modal (dark theme) --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" x-on:click="open = false"></div>

        <form method="post" action="{{ route('profile.destroy') }}"
              class="relative w-full max-w-md rounded-2xl border border-white/10 bg-[#12101a] p-6 shadow-2xl shadow-black/60"
              x-on:keydown.escape.window="open = false">
            @csrf
            @method('delete')

            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-red-500/15">
                <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>

            <h2 class="mt-4 text-lg font-bold text-white">Kya aap waqai account delete karna chahte hain?</h2>
            <p class="mt-1.5 text-sm text-slate-400">Account delete hone par tamam data hamesha ke liye khatam ho jayega. Confirm karne ke liye apna password likhen.</p>

            <div class="mt-5">
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password"
                       class="block w-full rounded-lg border border-white/10 bg-white/[0.04] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 shadow-inner outline-none transition focus:border-red-500/60 focus:ring-2 focus:ring-red-500/30">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-400" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" x-on:click="open = false"
                        class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/[0.04] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/[0.08]">
                    Cancel
                </button>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:bg-red-500">
                    Delete Account
                </button>
            </div>
        </form>
    </div>
</section>
