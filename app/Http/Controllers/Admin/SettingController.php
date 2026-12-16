<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request, ImageOptimizer $optimizer)
    {
        // Social links — khali chalenge, lekin bhare hon to durust URL hona chahiye
        $request->validate([
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
        ], [
            'facebook_url.url' => 'Facebook link durust URL nahi hai. Masalan: https://facebook.com/yourpage',
            'instagram_url.url' => 'Instagram link durust URL nahi hai. Masalan: https://instagram.com/yourpage',
        ]);

        // WhatsApp number validate + normalize (0349... ya 92349... dono chalenge)
        if ($request->filled('store_whatsapp')) {
            $normalized = Setting::normalizeWhatsapp($request->input('store_whatsapp'));

            if (! $normalized || strlen($normalized) < 10 || strlen($normalized) > 15) {
                return back()
                    ->withErrors(['store_whatsapp' => 'WhatsApp number durust nahi hai. Masalan: 03491583681 ya 923491583681'])
                    ->withInput();
            }

            $request->merge(['store_whatsapp' => $normalized]);
        }
        $textSettings = [
            // Hero content
            'hero_badge',
            'hero_title_line1',
            'hero_title_line2',
            'hero_subtitle',
            'hero_btn_primary',
            'hero_btn_secondary',

            // Featured card
            'hero_featured_label',
            'hero_featured_name',
            'hero_featured_price',

            // Stats labels
            'stats_label_models',
            'stats_label_categories',
            'stats_label_sold',

            // Store info
            'store_name',
            'store_whatsapp',
            'store_email',
            'store_phone',

            // Social links (footer mein tabhi dikhte hain jab set hon)
            'facebook_url',
            'instagram_url',

            // About Us
            'about_title',
            'about_text_1',
            'about_text_2',
            'about_btn_contact',
            'about_btn_whatsapp',
            'about_badge_1_title',
            'about_badge_1_label',
            'about_badge_2_title',
            'about_badge_2_label',
            'about_badge_3_title',
            'about_badge_3_label',
            'about_badge_4_title',
            'about_badge_4_label',

            // CTA
            'cta_badge',
            'cta_title',
            'cta_subtitle',
            'cta_btn_whatsapp',
            'cta_btn_email',

            // Footer
            'footer_description',
            'footer_copyright',
            'footer_shop_heading',
            'footer_contact_heading',
            'footer_link_1',
            'footer_link_2',
        ];

        foreach ($textSettings as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        // Hero image upload — Storage 'public' disk (optimized)
        if ($request->hasFile('hero_image')) {
            $request->validate([
                'hero_image' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $optimizer->delete(Setting::get('hero_image'));
            $stored = $optimizer->store($request->file('hero_image'), 'hero');
            Setting::set('hero_image', $stored['path']);
        }

        if ($request->boolean('remove_hero_image')) {
            $optimizer->delete(Setting::get('hero_image'));
            Setting::set('hero_image', '');
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}