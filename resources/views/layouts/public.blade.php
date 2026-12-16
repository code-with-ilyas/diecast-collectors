<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', $storeName . ' — Diecast Cars Pakistan')</title>
    <meta name="description" content="@yield('meta_description', 'Hot Wheels, Mini GT, Matchbox aur rare diecast models — asal photos aur condition ke sath. Order seedha WhatsApp par, koi account nahi chahiye.')">

    {{-- Open Graph (har page apni values de sakta hai) --}}
    <meta property="og:site_name" content="{{ $storeName }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', $storeName)">
    <meta property="og:description" content="@yield('og_description', 'New aur second-hand diecast cars — asal photos, saaf condition, WhatsApp par order.')">@yield('og_extra')
    <meta name="twitter:card" content="summary_large_image">

    @include('layouts.partials.favicon')

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-neutral-100 font-sans text-neutral-900 antialiased">

    {{-- ===== HEADER ===== --}}
    <header class="sticky top-0 z-50 border-b-[3px] border-red-600 bg-white shadow-sm">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2" aria-label="{{ $storeName }}">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-neutral-900">
                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                </span>
                <span class="text-[13px] font-black uppercase leading-tight tracking-tight sm:text-lg">
                    {{ $brandParts['main'] }}@if($brandParts['accent']) <span class="block text-red-600 sm:inline">{{ $brandParts['accent'] }}</span>@endif
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
                <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900' }}">Home</a>
                <a href="{{ route('shop.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('shop.index') || request()->routeIs('products.show') ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900' }}">Shop</a>
                <a href="{{ route('offers.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('offers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900' }}">Offers</a>
                <a href="{{ route('blog.index') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('blog.*') ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900' }}">Blog</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" aria-label="Admin Dashboard"
                       class="inline-flex items-center gap-1.5 rounded-full border-2 border-neutral-900 px-2.5 py-1.5 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white sm:px-3.5 sm:py-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" aria-label="Admin Login"
                       class="inline-flex items-center gap-1.5 rounded-full border-2 border-neutral-900 px-2.5 py-1.5 text-sm font-bold text-neutral-900 transition hover:bg-neutral-900 hover:text-white sm:px-3.5 sm:py-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden sm:inline">Admin Login</span>
                    </a>
                @endauth

                <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-full bg-green-500 px-3.5 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-green-600">
                    <x-public.whatsapp-icon class="h-4 w-4" />
                    <span class="hidden sm:inline">WhatsApp</span><span class="sm:hidden">Chat</span>
                </a>

                <button id="mobileMenuBtn" type="button" class="rounded-lg p-2 text-neutral-700 transition hover:bg-neutral-100 md:hidden" aria-label="Menu kholen" aria-expanded="false">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <nav id="mobileMenu" class="hidden border-t border-neutral-200 bg-white px-4 py-3 md:hidden" aria-label="Mobile">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">Home</a>
                <a href="{{ route('shop.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('shop.index') || request()->routeIs('products.show') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">Shop</a>
                <a href="{{ route('offers.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('offers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">Offers</a>
                <a href="{{ route('blog.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('blog.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">Blog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Admin Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Admin Login</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="mt-16 bg-neutral-950 text-neutral-300">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="text-lg font-black uppercase tracking-tight text-white">
                        {{ $brandParts['main'] }}@if($brandParts['accent']) <span class="text-red-500">{{ $brandParts['accent'] }}</span>@endif
                    </div>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-neutral-400">{{ $footer['description'] }}</p>

                    @if(! empty($store['social']))
                        <div class="mt-5 flex items-center gap-3">
                            @isset($store['social']['facebook'])
                                <a href="{{ $store['social']['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                                   class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-red-600">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                            @endisset
                            @isset($store['social']['instagram'])
                                <a href="{{ $store['social']['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                                   class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-red-600">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            @endisset
                        </div>
                    @endif
                </div>

                <div>
                    <div class="text-xs font-extrabold uppercase tracking-[0.15em] text-white">{{ $footer['shop_heading'] }}</div>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="transition hover:text-red-400">Shop All Models</a></li>
                        <li><a href="{{ route('shop.index', ['featured' => 1]) }}" class="transition hover:text-red-400">Featured</a></li>
                        <li><a href="{{ route('offers.index') }}" class="transition hover:text-red-400">Special Offers</a></li>
                        <li><a href="{{ route('blog.index') }}" class="transition hover:text-red-400">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <div class="text-xs font-extrabold uppercase tracking-[0.15em] text-white">{{ $footer['contact_heading'] }}</div>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 transition hover:text-green-400">
                                <x-public.whatsapp-icon class="h-4 w-4" /> {{ $store['phone'] }}
                            </a>
                        </li>
                        <li><a href="mailto:{{ $store['email'] }}" class="transition hover:text-red-400">{{ $store['email'] }}</a></li>
                        <li class="pt-1 text-neutral-500">Order sirf WhatsApp par — koi account nahi chahiye.</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-neutral-500 sm:flex-row">
                <div>© {{ date('Y') }} {{ $footer['copyright'] }}</div>
                @auth
                    <a href="{{ route('dashboard') }}" class="transition hover:text-white">Admin Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="transition hover:text-white">Admin Login</a>
                @endauth
            </div>
        </div>
    </footer>

    {{-- ===== FLOATING WHATSAPP BUTTON (har page par) ===== --}}
    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp par baat karen"
       class="fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-green-500 text-white shadow-lg shadow-green-600/40 transition hover:scale-105 hover:bg-green-600">
        <x-public.whatsapp-icon class="h-7 w-7" />
    </a>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function () {
            var menu = document.getElementById('mobileMenu');
            var open = menu.classList.toggle('hidden') === false;
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    </script>
    @stack('scripts')
</body>

</html>
