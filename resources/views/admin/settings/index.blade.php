<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-white">Site Settings</h2>
            <p class="text-xs text-slate-500">Homepage sections aur store info manage karein</p>
        </div>
    </x-slot>

    @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
        <ul class="text-xs text-red-300 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Content --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- 1. HERO CONTENT --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-violet-500/20 text-violet-400 text-xs font-bold">1</span>
                        Hero Section Content
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Badge Text</label>
                            <input type="text" name="hero_badge" value="{{ $settings['hero_badge'] ?? 'Premium Diecast · Pakistan' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title Line 1</label>
                                <input type="text" name="hero_title_line1" value="{{ $settings['hero_title_line1'] ?? 'Collect the' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title Line 2 (Gradient)</label>
                                <input type="text" name="hero_title_line2" value="{{ $settings['hero_title_line2'] ?? 'Rarest Models' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Subtitle</label>
                            <textarea name="hero_subtitle" rows="3"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">{{ $settings['hero_subtitle'] ?? 'Hot Wheels, JDM legends, muscle cars, and fantasy models — handpicked for true collectors.' }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Primary Button</label>
                                <input type="text" name="hero_btn_primary" value="{{ $settings['hero_btn_primary'] ?? 'Browse Shop' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Secondary Button</label>
                                <input type="text" name="hero_btn_secondary" value="{{ $settings['hero_btn_secondary'] ?? 'View Categories' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-violet-500/50">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. FEATURED CARD --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-fuchsia-500/20 text-fuchsia-400 text-xs font-bold">2</span>
                        Featured Card (Hero Image Overlay)
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Featured Label</label>
                            <input type="text" name="hero_featured_label" value="{{ $settings['hero_featured_label'] ?? 'Featured Model' }}"
                                placeholder="Featured Model"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-fuchsia-500/50">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Custom Name (Optional)</label>
                                <input type="text" name="hero_featured_name" value="{{ $settings['hero_featured_name'] ?? '' }}"
                                    placeholder="Empty = product name"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-fuchsia-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Custom Price (Optional)</label>
                                <input type="text" name="hero_featured_price" value="{{ $settings['hero_featured_price'] ?? '' }}"
                                    placeholder="Empty = product price"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-fuchsia-500/50">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. STATS LABELS --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-cyan-500/20 text-cyan-400 text-xs font-bold">3</span>
                        Stats Labels
                    </h3>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Models</label>
                            <input type="text" name="stats_label_models" value="{{ $settings['stats_label_models'] ?? 'Models' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Categories</label>
                            <input type="text" name="stats_label_categories" value="{{ $settings['stats_label_categories'] ?? 'Categories' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Sold</label>
                            <input type="text" name="stats_label_sold" value="{{ $settings['stats_label_sold'] ?? 'Sold' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-cyan-500/50">
                        </div>
                    </div>
                </div>

                {{-- 4. STORE INFO --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-emerald-500/20 text-emerald-400 text-xs font-bold">4</span>
                        Store Contact Info
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Store / Website Name</label>
                            <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'Diecast Collectors By Faizan' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-emerald-500/50">
                            <p class="text-[10px] text-slate-500 mt-1">Header, footer aur page titles mein yahi naam dikhega</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">WhatsApp Number</label>
                            <input type="text" name="store_whatsapp" value="{{ $settings['store_whatsapp'] ?? '923491583681' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-emerald-500/50">
                            <p class="text-[10px] text-slate-500 mt-1">Without + and spaces (e.g., 923001234567)</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Email</label>
                                <input type="email" name="store_email" value="{{ $settings['store_email'] ?? 'hello@diecastcollectors.pk' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-emerald-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Phone</label>
                                <input type="text" name="store_phone" value="{{ $settings['store_phone'] ?? '+92 300 000 0000' }}"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-emerald-500/50">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Facebook Page Link</label>
                                <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" placeholder="https://facebook.com/yourpage"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Instagram Link</label>
                                <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" placeholder="https://instagram.com/yourpage"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white placeholder-slate-600 focus:outline-none focus:border-emerald-500/50">
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-500">Social links footer mein tabhi dikhenge jab yahan bhare hon — khali chhorne par kuch nazar nahi aayega</p>
                    </div>
                </div>

                {{-- 5. ABOUT US --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-sky-500/20 text-sky-400 text-xs font-bold">5</span>
                        About Us Content
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Heading</label>
                            <input type="text" name="about_title" value="{{ $settings['about_title'] ?? 'About Diecast Collectors' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Paragraph 1</label>
                            <textarea name="about_text_1" rows="2"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">{{ $settings['about_text_1'] ?? 'Assalam-o-Alaikum! Main Faizan hoon — ek passionate diecast collector from Pakistan.' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Paragraph 2</label>
                            <textarea name="about_text_2" rows="2"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">{{ $settings['about_text_2'] ?? 'Main Hot Wheels aur rare diecast models collect karta hoon aur genuine collectors tak pahunchata hoon.' }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Contact Button</label>
                                <input type="text" name="about_btn_contact" value="{{ $settings['about_btn_contact'] ?? 'Get in Touch' }}"
                                    placeholder="Get in Touch"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">WhatsApp Button</label>
                                <input type="text" name="about_btn_whatsapp" value="{{ $settings['about_btn_whatsapp'] ?? 'WhatsApp' }}"
                                    placeholder="WhatsApp"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">
                            </div>
                        </div>

                        <div class="border-t border-white/10 pt-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Trust Badges (4)</div>

                            @php
                            $defaultBadges = [
                                1 => ['100%', 'Authentic Models'],
                                2 => ['Fast', 'Nationwide Delivery'],
                                3 => ['Trusted', 'By Collectors'],
                                4 => ['Safe', 'Packing & Shipping'],
                            ];
                            @endphp

                            @foreach([1, 2, 3, 4] as $i)
                            <div class="grid grid-cols-2 gap-3 mb-2">
                                <div>
                                    <input type="text" name="about_badge_{{ $i }}_title"
                                        value="{{ $settings['about_badge_' . $i . '_title'] ?? $defaultBadges[$i][0] }}"
                                        placeholder="Badge {{ $i }} Title"
                                        class="block w-full px-3 py-2 text-xs bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">
                                </div>
                                <div>
                                    <input type="text" name="about_badge_{{ $i }}_label"
                                        value="{{ $settings['about_badge_' . $i . '_label'] ?? $defaultBadges[$i][1] }}"
                                        placeholder="Badge {{ $i }} Label"
                                        class="block w-full px-3 py-2 text-xs bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-sky-500/50">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 6. CTA --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-rose-500/20 text-rose-400 text-xs font-bold">6</span>
                        Get in Touch (CTA) Content
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Badge Text</label>
                            <input type="text" name="cta_badge" value="{{ $settings['cta_badge'] ?? 'Get in Touch' }}"
                                placeholder="Get in Touch"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-rose-500/50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Title</label>
                            <input type="text" name="cta_title" value="{{ $settings['cta_title'] ?? 'Looking for a Specific Model?' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-rose-500/50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Subtitle</label>
                            <textarea name="cta_subtitle" rows="2"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-rose-500/50">{{ $settings['cta_subtitle'] ?? 'Koi khaas diecast chahiye? Message karein — main aap ke liye dhoondh dunga.' }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">WhatsApp Button</label>
                                <input type="text" name="cta_btn_whatsapp" value="{{ $settings['cta_btn_whatsapp'] ?? 'WhatsApp Us' }}"
                                    placeholder="WhatsApp Us"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-rose-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Email Button</label>
                                <input type="text" name="cta_btn_email" value="{{ $settings['cta_btn_email'] ?? 'Email' }}"
                                    placeholder="Email"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-rose-500/50">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 7. FOOTER --}}
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-slate-500/20 text-slate-400 text-xs font-bold">7</span>
                        Footer Content
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                            <textarea name="footer_description" rows="2"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">{{ $settings['footer_description'] ?? "Pakistan's trusted destination for premium Hot Wheels and diecast collectibles." }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Copyright Text</label>
                            <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? 'Diecast Collectors By Faizan. All rights reserved.' }}"
                                class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Shop Heading</label>
                                <input type="text" name="footer_shop_heading" value="{{ $settings['footer_shop_heading'] ?? 'Shop' }}"
                                    placeholder="Shop"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Contact Heading</label>
                                <input type="text" name="footer_contact_heading" value="{{ $settings['footer_contact_heading'] ?? 'Contact' }}"
                                    placeholder="Contact"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Link 1 Text</label>
                                <input type="text" name="footer_link_1" value="{{ $settings['footer_link_1'] ?? 'Categories' }}"
                                    placeholder="Categories"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Link 2 Text</label>
                                <input type="text" name="footer_link_2" value="{{ $settings['footer_link_2'] ?? 'Latest Arrivals' }}"
                                    placeholder="Latest Arrivals"
                                    class="block w-full px-3 py-2.5 text-sm bg-white/[0.03] border border-white/10 rounded-lg text-white focus:outline-none focus:border-slate-500/50">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Hero Image + Save --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-amber-500/20 text-amber-400 text-xs font-bold">8</span>
                        Hero Image
                    </h3>

                    @if(!empty($settings['hero_image']))
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $settings['hero_image']) }}" alt="Hero" class="w-full rounded-lg border border-white/10">
                        <label class="mt-2 flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remove_hero_image" value="1" class="h-4 w-4 rounded border-white/20 bg-white/[0.03] text-red-500">
                            <span class="text-xs text-red-400">Remove current image</span>
                        </label>
                    </div>
                    @else
                    <div class="mb-4 flex h-40 items-center justify-center rounded-lg border border-dashed border-white/20 bg-white/[0.02]">
                        <div class="text-center">
                            <svg class="mx-auto h-8 w-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="mt-2 text-xs text-slate-500">No image</p>
                        </div>
                    </div>
                    @endif

                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Upload New Image</label>
                    <input type="file" name="hero_image" accept="image/*"
                        class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-violet-500/20 file:text-violet-400 hover:file:bg-violet-500/30 file:cursor-pointer">
                    <p class="text-[10px] text-slate-500 mt-2">Recommended: 800x800px, max 5MB.</p>
                </div>

                <div class="rounded-2xl border border-white/[0.08] bg-white/[0.02] p-6">
                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-cyan-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/30 hover:from-violet-500 hover:to-cyan-400 transition">
                        Save All Settings
                    </button>
                    <p class="text-[10px] text-slate-500 mt-3 text-center">Changes take effect immediately</p>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>