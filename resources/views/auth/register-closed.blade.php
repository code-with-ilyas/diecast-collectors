<x-guest-layout>
    <div class="text-center space-y-5">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500/10 border border-emerald-500/30">
            <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <div>
            <h1 class="text-xl font-bold text-white">Registration Band Hai</h1>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">
                Faizan Diecasts par order ke liye account ki zaroorat nahi hai.
                Jo model pasand aaye, us ke page se seedha WhatsApp par order karen —
                hum wahi se confirm kar denge.
            </p>
        </div>

        <div class="space-y-3">
            <a href="https://wa.me/{{ \App\Models\Setting::whatsapp() }}" target="_blank"
               class="flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-500 transition">
                WhatsApp Par Rabta Karen
            </a>

            <a href="{{ route('shop.index') }}"
               class="flex w-full items-center justify-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/[0.06] transition">
                Shop Dekhen
            </a>
        </div>

        <p class="text-xs text-slate-500">
            Admin hain?
            <a href="{{ route('login') }}" class="font-semibold text-violet-400 hover:text-violet-300">Login karen</a>
        </p>
    </div>
</x-guest-layout>
