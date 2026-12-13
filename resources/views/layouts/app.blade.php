<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Diecast Collectors') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#08070d] text-slate-100 selection:bg-violet-500/30">

    {{-- Ambient background --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute top-0 left-1/4 h-[500px] w-[500px] rounded-full bg-violet-600/10 blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/4 h-[400px] w-[400px] rounded-full bg-cyan-500/10 blur-[100px]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff04_1px,transparent_1px),linear-gradient(to_bottom,#ffffff04_1px,transparent_1px)] bg-[size:64px_64px] opacity-40"></div>
    </div>

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Content --}}
    <div class="lg:pl-72 min-h-screen">
        {{-- Top bar --}}
        <header class="sticky top-0 z-30 border-b border-white/[0.06] bg-[#08070d]/85 backdrop-blur-2xl">
            <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    {{-- Mobile menu button --}}
                    <button id="mobileSidebarBtn" class="lg:hidden rounded-lg p-2 text-slate-400 hover:text-white hover:bg-white/[0.04] transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    {{-- Page title --}}
                    <div>
                        @isset($header)
                            {{ $header }}
                        @else
                            <h2 class="text-lg font-bold text-white">Dashboard</h2>
                        @endisset
                    </div>
                </div>

                {{-- Right side — Store link + User dropdown --}}
                <div class="flex items-center gap-3">
                   

                    {{-- User Dropdown --}}
                    <div class="relative" id="userDropdownContainer">
                        <button
                            type="button"
                            id="userDropdownBtn"
                            class="flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-2 py-1.5 hover:border-violet-500/40 hover:bg-white/[0.05] transition"
                        >
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-cyan-400 text-xs font-bold text-white shadow-lg shadow-violet-500/30">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-bold text-white leading-tight">{{ Auth::user()->name }}</div>
                                <div class="text-[10px] text-slate-500 leading-tight">{{ Str::limit(Auth::user()->email, 18) }}</div>
                            </div>
                            <svg class="hidden sm:block h-4 w-4 text-slate-500" id="chevronIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div id="userDropdownMenu" class="hidden absolute right-0 mt-2 w-64 origin-top-right rounded-xl border border-white/[0.08] bg-[#0f0d14] shadow-2xl shadow-black/60 overflow-hidden">
                            {{-- User info header --}}
                            <div class="border-b border-white/[0.06] p-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-cyan-400 text-sm font-bold text-white shadow-lg shadow-violet-500/30">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</div>
                                        <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Menu items --}}
                            <div class="p-2">
                                <a href="{{ url('/') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/[0.04] hover:text-white transition">
                                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    View Store
                                </a>

                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/[0.04] hover:text-white transition">
                                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Profile Settings
                                </a>

                                <div class="my-1 border-t border-white/[0.06]"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>

    {{-- Scripts --}}
    <script>
        // Mobile sidebar toggle
        document.getElementById('mobileSidebarBtn')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.toggle('hidden');
        });
        document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            this.classList.add('hidden');
        });

        // User dropdown toggle
        const dropdownBtn = document.getElementById('userDropdownBtn');
        const dropdownMenu = document.getElementById('userDropdownMenu');
        const chevronIcon = document.getElementById('chevronIcon');
        const dropdownContainer = document.getElementById('userDropdownContainer');

        dropdownBtn?.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('hidden');
            if (chevronIcon) {
                chevronIcon.style.transform = dropdownMenu.classList.contains('hidden')
                    ? 'rotate(0deg)'
                    : 'rotate(180deg)';
                chevronIcon.style.transition = 'transform 0.2s';
            }
        });

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            if (dropdownContainer && !dropdownContainer.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
                if (chevronIcon) chevronIcon.style.transform = 'rotate(0deg)';
            }
        });

        // Close dropdown on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                dropdownMenu.classList.add('hidden');
                if (chevronIcon) chevronIcon.style.transform = 'rotate(0deg)';
            }
        });
    </script>
</body>
</html>