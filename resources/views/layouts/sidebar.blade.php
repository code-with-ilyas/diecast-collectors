{{-- Sidebar Overlay (mobile) --}}
<div id="sidebarOverlay" class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm hidden lg:hidden"></div>

{{-- Sidebar --}}
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 border-r border-white/[0.06] bg-[#0a0910]/95 backdrop-blur-xl flex flex-col transition-transform duration-300 lg:translate-x-0 -translate-x-full">

    {{-- Brand --}}
    <div class="flex h-16 items-center border-b border-white/[0.06] px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-red-600 to-red-500 shadow-lg shadow-red-500/40">
                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z" />
                </svg>
            </div>
            @php $brand = \App\View\Composers\PublicLayoutComposer::brandParts(\App\Models\Setting::storeName()); @endphp
            <div>
                <div class="text-sm font-bold tracking-tight text-white">{{ $brand['main'] }}@if($brand['accent']) <span class="text-red-500">{{ $brand['accent'] }}</span>@endif</div>
                <div class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold">Admin Panel</div>
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
        {{-- Main --}}
        <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">Main</div>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>

        {{-- Management --}}
        <div class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">Management</div>

        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.products.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.products.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Products
        </a>

        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.categories.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            Categories
        </a>

        <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.brands.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.brands.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            Brands
        </a>

        {{-- Transactions --}}
        <div class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">Transactions</div>

        <a href="{{ route('admin.sales.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.sales.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.sales.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Sales
        </a>

        <a href="{{ route('admin.purchases.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.purchases.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.purchases.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            Purchases
        </a>

        <a href="{{ route('admin.offers.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.offers.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.offers.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            Offers
        </a>
        {{-- Reports --}}
        <div class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">Reports</div>

        <a href="{{ route('admin.reports.profit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.reports.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Profit Reports
        </a>

        {{-- System — NEW SECTION --}}
        <div class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">System</div>

        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.settings.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Site Settings
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.reviews.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.reviews.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            Reviews
        </a>

        <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.posts.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('admin.posts.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
            </svg>
            Blog Posts
        </a>

        {{-- Account --}}
        <div class="px-3 mt-6 mb-2 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-600">Account</div>

        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('profile.*') ? 'bg-gradient-to-r from-violet-600/20 to-cyan-500/20 text-white border border-violet-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }} transition-all">
            <svg class="h-5 w-5 {{ request()->routeIs('profile.*') ? 'text-violet-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Profile
        </a>
    </nav>

    {{-- User info --}}
    <div class="border-t border-white/[0.06] p-3">
        <div class="flex items-center gap-3 rounded-lg bg-white/[0.03] p-3">
            <x-user-avatar :user="Auth::user()" size="h-10 w-10 text-sm" />
            <div class="flex-1 min-w-0">
                <div class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg border border-red-500/20 bg-red-500/5 px-3 py-2 text-sm font-medium text-red-400 hover:bg-red-500/10 hover:border-red-500/40 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>