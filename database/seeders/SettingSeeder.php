<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Hero section
            ['key' => 'hero_badge', 'value' => 'Premium Diecast · Pakistan', 'type' => 'string'],
            ['key' => 'hero_title_line1', 'value' => 'Collect the', 'type' => 'string'],
            ['key' => 'hero_title_line2', 'value' => 'Rarest Models', 'type' => 'string'],
            ['key' => 'hero_subtitle', 'value' => 'Hot Wheels, JDM legends, muscle cars, and fantasy models — handpicked for true collectors.', 'type' => 'string'],
            ['key' => 'hero_btn_primary', 'value' => 'Browse Shop', 'type' => 'string'],
            ['key' => 'hero_btn_secondary', 'value' => 'View Categories', 'type' => 'string'],
            ['key' => 'hero_featured_label', 'value' => 'Featured Model', 'type' => 'string'],

            // Stats labels
            ['key' => 'stats_label_models', 'value' => 'Models', 'type' => 'string'],
            ['key' => 'stats_label_categories', 'value' => 'Categories', 'type' => 'string'],
            ['key' => 'stats_label_sold', 'value' => 'Sold', 'type' => 'string'],

            // Store info
            ['key' => 'store_name', 'value' => 'Diecast Collectors By Faizan', 'type' => 'string'],
            ['key' => 'store_whatsapp', 'value' => '923491583681', 'type' => 'string'],
            ['key' => 'store_email', 'value' => 'hello@diecastcollectors.pk', 'type' => 'string'],
            ['key' => 'store_phone', 'value' => '+92 349 1583681', 'type' => 'string'],

            // Social links — admin panel se bhare jayenge; khali hon to footer mein nazar nahi aate
            ['key' => 'facebook_url', 'value' => '', 'type' => 'string'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'string'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        // Purana placeholder number (923000000000) asal number se badal do,
        // lekin admin ka khud set kiya hua number kabhi overwrite na karo.
        Setting::where('key', 'store_whatsapp')
            ->where('value', '923000000000')
            ->update(['value' => '923491583681']);

        // Purana default naam naye brand naam se badal do (admin ka set kiya hua naam mehfooz rahega)
        Setting::where('key', 'store_name')
            ->where('value', 'Faizan Diecasts')
            ->update(['value' => 'Diecast Collectors By Faizan']);
    }
}