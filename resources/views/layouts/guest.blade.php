<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Models\Setting::storeName() }}</title>

    @include('layouts.partials.favicon')

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#08070d] text-slate-100 selection:bg-violet-500/30 h-screen overflow-hidden">
    {{-- Ambient background --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute top-0 left-1/4 h-[500px] w-[500px] rounded-full bg-violet-600/20 blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/4 h-[400px] w-[400px] rounded-full bg-cyan-500/15 blur-[100px]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:64px_64px] opacity-40"></div>
    </div>

    {{-- ===== TOP BAR ===== --}}
    <header class="absolute top-0 left-0 right-0 z-20 px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            {{-- Brand name — LEFT, read-only --}}
            <div class="flex items-center gap-2.5 select-none">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-red-600 to-red-500 shadow-lg shadow-red-500/40">
                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" />
                    </svg>
                </div>
                @php $brand = \App\View\Composers\PublicLayoutComposer::brandParts(\App\Models\Setting::storeName()); @endphp
                <span class="text-base font-bold tracking-tight">{{ $brand['main'] }}@if($brand['accent']) <span class="text-red-500">{{ $brand['accent'] }}</span>@endif</span>
            </div>

            {{-- Back to Home — RIGHT --}}
            <a href="{{ url('/') }}" class="group inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-3.5 py-2 text-sm font-medium text-slate-400 hover:text-violet-400 hover:border-violet-500/40 hover:bg-violet-500/5 transition-all duration-200">
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="hidden sm:inline">Back to Home</span>
            </a>
        </div>
    </header>

    {{-- ===== MAIN CONTENT — SPLIT LAYOUT, NO SCROLL ===== --}}
    <div class="h-screen flex items-center justify-center pt-16 pb-6 px-4">
        <div class="w-full max-w-6xl h-full max-h-[calc(100vh-6rem)] grid lg:grid-cols-2 rounded-3xl overflow-hidden border border-white/10 bg-gradient-to-b from-white/[0.03] to-white/[0.01] shadow-2xl shadow-violet-500/10">

            {{-- ===== LEFT SIDE — Car Image Showcase ===== --}}
            <div class="relative hidden lg:block overflow-hidden bg-gradient-to-br from-red-900/40 via-[#0f0d14] to-neutral-900/60">
                @php
                    // Login par dukaan ki asal featured car ki photo; na ho to local branded image
                    $heroProduct = \App\Models\Product::featured()->with(['primaryImage', 'images'])->latest()->first();
                    $heroImage = $heroProduct?->display_image?->url ?? asset('images/login-hero.svg');
                @endphp
                <img
                    src="{{ $heroImage }}"
                    alt="{{ \App\Models\Setting::storeName() }} — Premium Diecast Car"
                    class="absolute inset-0 h-full w-full object-cover opacity-70"
                    onerror="this.style.display='none'"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-[#08070d] via-[#08070d]/60 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-red-600/25 via-transparent to-neutral-900/30"></div>
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:40px_40px]"></div>

                <div class="relative h-full flex flex-col justify-between p-8 lg:p-10">
                    <div class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-black/40 backdrop-blur-md px-4 py-1.5 text-xs font-bold uppercase tracking-[0.15em] text-white">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-red-500 opacity-75 animate-ping"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                        </span>
                        Premium Diecast Collection
                    </div>

                    <div>
                        <h2 class="text-3xl lg:text-4xl font-black tracking-tight text-white leading-tight">
                            Curated for<br>
                            <span class="bg-gradient-to-r from-red-500 via-rose-400 to-red-600 bg-clip-text text-transparent">
                                True Collectors
                            </span>
                        </h2>
                        <p class="mt-3 max-w-sm text-sm text-slate-300 leading-relaxed">
                            Handpicked Hot Wheels, JDM legends, and rare diecast models — managed from one place.
                        </p>

                        @php
                            $modelsCount = \App\Models\Product::count();
                            $brandsCount = \App\Models\Brand::count();
                            $soldCount = \App\Models\Product::where('status', 'sold')->count();
                        @endphp
                        <div class="mt-6 flex gap-6">
                            <div>
                                <div class="text-xl font-black text-white">{{ $modelsCount }}<span class="text-red-500">+</span></div>
                                <div class="text-[10px] uppercase tracking-[0.15em] text-slate-400 font-semibold mt-0.5">Models</div>
                            </div>
                            <div class="border-l border-white/20 pl-6">
                                <div class="text-xl font-black text-white">{{ $brandsCount }}<span class="text-red-500">+</span></div>
                                <div class="text-[10px] uppercase tracking-[0.15em] text-slate-400 font-semibold mt-0.5">Brands</div>
                            </div>
                            <div class="border-l border-white/20 pl-6">
                                <div class="text-xl font-black text-white">{{ $soldCount }}<span class="text-red-500">✓</span></div>
                                <div class="text-[10px] uppercase tracking-[0.15em] text-slate-400 font-semibold mt-0.5">Sold</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== RIGHT SIDE — Login Form (header at top, form below) ===== --}}
            <div class="flex flex-col px-8 py-8 sm:px-12 lg:px-14 overflow-y-auto">

                {{-- ===== CARD HEADER — Top of Box ===== --}}
                <div class="mb-7 pb-6 border-b border-white/[0.06]">
                    <p class="mb-2 text-xs text-violet-400 uppercase tracking-[0.2em] font-bold select-none">
                        Admin Access
                    </p>
                    <h1 class="text-2xl lg:text-3xl font-black tracking-tight text-white mb-2">
                        Welcome Back
                    </h1>
                    <p class="text-sm text-slate-400">
                        Sign in to your admin account to continue.
                    </p>
                </div>

                {{-- ===== FORM — Below Header ===== --}}
                <div class="flex-1">
                    {{ $slot }}
                </div>

            </div>

        </div>
    </div>
</body>

</html>