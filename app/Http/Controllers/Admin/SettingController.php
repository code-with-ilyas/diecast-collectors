<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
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
            'store_whatsapp',
            'store_email',
            'store_phone',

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

        // Hero image upload
        if ($request->hasFile('hero_image')) {
            $request->validate([
                'hero_image' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $file = $request->file('hero_image');
            $filename = 'hero_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('storage/hero');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $oldImage = Setting::get('hero_image');
            if ($oldImage && file_exists(public_path('storage/' . $oldImage))) {
                unlink(public_path('storage/' . $oldImage));
            }

            $file->move($destinationPath, $filename);
            Setting::set('hero_image', 'hero/' . $filename);
        }

        if ($request->boolean('remove_hero_image')) {
            $oldImage = Setting::get('hero_image');
            if ($oldImage && file_exists(public_path('storage/' . $oldImage))) {
                unlink(public_path('storage/' . $oldImage));
            }
            Setting::set('hero_image', '');
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}