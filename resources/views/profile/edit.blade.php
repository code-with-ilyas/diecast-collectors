<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold text-white">Profile</h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6">
        {{-- ===== Profile header card ===== --}}
        <div class="overflow-hidden rounded-2xl border border-white/[0.06] bg-white/[0.03] shadow-xl shadow-black/20">
            <div class="h-20 bg-gradient-to-r from-red-700 via-red-600 to-neutral-900 sm:h-24"></div>
            <div class="px-5 pb-6 sm:px-8">
                <div class="-mt-10 flex flex-col gap-4 sm:-mt-12 sm:flex-row sm:items-end sm:gap-5">
                    <div class="w-fit shrink-0 rounded-full ring-4 ring-[#0d0b13]">
                        <x-user-avatar :user="$user" size="h-20 w-20 text-2xl sm:h-24 sm:w-24 sm:text-3xl" />
                    </div>
                    <div class="min-w-0 flex-1 pb-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="truncate text-xl font-bold text-white sm:text-2xl">{{ $user->name }}</h1>
                            @if ($user->isAdmin())
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-600 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-white">
                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                                    Admin
                                </span>
                            @endif
                        </div>
                        <p class="mt-0.5 truncate text-sm text-slate-400">{{ $user->email }}</p>
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Member since {{ $user->created_at?->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Profile photo ===== --}}
        <div class="rounded-2xl border border-white/[0.06] bg-white/[0.03] p-5 shadow-xl shadow-black/20 sm:p-8">
            @include('profile.partials.update-avatar-form')
        </div>

        {{-- ===== Profile information ===== --}}
        <div class="rounded-2xl border border-white/[0.06] bg-white/[0.03] p-5 shadow-xl shadow-black/20 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- ===== Password ===== --}}
        <div class="rounded-2xl border border-white/[0.06] bg-white/[0.03] p-5 shadow-xl shadow-black/20 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- ===== Danger zone ===== --}}
        <div class="rounded-2xl border border-red-500/25 bg-red-500/[0.04] p-5 shadow-xl shadow-black/20 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

    {{-- Chhota success toast (bara popup nahi) --}}
    @if (session('status'))
        @php
            $toastMessages = [
                'profile-updated' => 'Profile save ho gaya.',
                'password-updated' => 'Password update ho gaya.',
                'avatar-updated' => 'Profile photo save ho gayi.',
                'avatar-removed' => 'Profile photo hata di gayi.',
            ];
        @endphp
        @isset($toastMessages[session('status')])
            <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3500)"
                 class="fixed bottom-5 right-5 z-[80] flex items-center gap-2.5 rounded-xl border border-emerald-500/30 bg-[#0c1710] px-4 py-3 text-sm font-semibold text-emerald-300 shadow-2xl shadow-black/50">
                <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $toastMessages[session('status')] }}
                <button type="button" x-on:click="show = false" class="ml-1 text-emerald-500 transition hover:text-emerald-300" aria-label="Band karen">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endisset
    @endif
</x-app-layout>
