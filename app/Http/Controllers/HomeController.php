<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\OfferItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        // Featured product
        $featuredProduct = Product::featured()
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'category'])
            ->first();

        if (!$featuredProduct) {
            $featuredProduct = Product::where('status', 'available')
                ->where('stock_quantity', '>', 0)
                ->with(['primaryImage', 'images', 'category'])
                ->latest()
                ->first();
        }

        // Categories
        $categories = Category::active()
            ->ordered()
            ->withCount(['products' => function ($q) {
                $q->where('status', 'available')
                  ->where('stock_quantity', '>', 0);
            }])
            ->take(8)
            ->get();

        // Latest products
        $latestProducts = Product::where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'category', 'brand'])
            ->latest()
            ->take(8)
            ->get();

        // Featured products (home ka Featured section)
        $featuredProducts = Product::featured()
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'category', 'brand'])
            ->latest()
            ->take(8)
            ->get();

        // Active offers
        $activeOffers = Offer::active()
            ->with(['items' => function ($q) {
                $q->where('is_sold', false)
                  ->with(['product.primaryImage', 'product.images', 'product.category'])
                  ->orderBy('sort_order');
            }])
            ->ordered()
            ->take(3)
            ->get()
            ->filter(fn($offer) => $offer->items->count() > 0);

        // Sold offer items
        $soldOfferItems = OfferItem::where('is_sold', true)
            ->with(['product.primaryImage', 'product.category', 'offer'])
            ->orderByDesc('sold_at')
            ->take(8)
            ->get();

        // Featured reviews
        $featuredReviews = Review::approved()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        if ($featuredReviews->isEmpty()) {
            $featuredReviews = Review::approved()
                ->latest()
                ->take(6)
                ->get();
        }

        $reviewStats = [
            'total' => Review::approved()->count(),
            'avg_rating' => round(Review::approved()->avg('rating') ?? 0, 1),
        ];

        // ✅ NAYA: Latest blog posts
        $latestPosts = Post::published()
            ->latest()
            ->take(3)
            ->get();

        // Stats
        $totalProducts = Product::count();
        $availableProducts = Product::where('status', 'available')->where('stock_quantity', '>', 0)->count();
        $totalCategories = Category::active()->count();
        $totalSold = Product::where('status', 'sold')->count();

        // Hero content
        $hero = [
            'badge' => Setting::get('hero_badge', 'Premium Diecast · Pakistan'),
            'title_line1' => Setting::get('hero_title_line1', 'Collect the'),
            'title_line2' => Setting::get('hero_title_line2', 'Rarest Models'),
            'subtitle' => Setting::get('hero_subtitle', 'Hot Wheels, JDM legends, muscle cars, and fantasy models — handpicked for true collectors.'),
            'btn_primary' => Setting::get('hero_btn_primary', 'Browse Shop'),
            'btn_secondary' => Setting::get('hero_btn_secondary', 'View Categories'),
            'featured_label' => Setting::get('hero_featured_label', 'Featured Model'),
            'featured_name' => Setting::get('hero_featured_name', ''),
            'featured_price' => Setting::get('hero_featured_price', ''),
            'image' => Setting::get('hero_image', ''),
        ];

        $statsLabels = [
            'models' => Setting::get('stats_label_models', 'Models'),
            'categories' => Setting::get('stats_label_categories', 'Categories'),
            'sold' => Setting::get('stats_label_sold', 'Sold'),
        ];

        $store = Setting::storeInfo();

        $about = [
            'title' => Setting::get('about_title', 'About ' . Setting::storeName()),
            'text_1' => Setting::get('about_text_1', 'Assalam-o-Alaikum! Main Faizan hoon — ek passionate diecast collector from Pakistan.'),
            'text_2' => Setting::get('about_text_2', 'Main Hot Wheels aur rare diecast models collect karta hoon aur genuine collectors tak pahunchata hoon.'),
            'btn_contact' => Setting::get('about_btn_contact', 'Get in Touch'),
            'btn_whatsapp' => Setting::get('about_btn_whatsapp', 'WhatsApp'),
            'badge_1_title' => Setting::get('about_badge_1_title', '100%'),
            'badge_1_label' => Setting::get('about_badge_1_label', 'Authentic Models'),
            'badge_2_title' => Setting::get('about_badge_2_title', 'Fast'),
            'badge_2_label' => Setting::get('about_badge_2_label', 'Nationwide Delivery'),
            'badge_3_title' => Setting::get('about_badge_3_title', 'Trusted'),
            'badge_3_label' => Setting::get('about_badge_3_label', 'By Collectors'),
            'badge_4_title' => Setting::get('about_badge_4_title', 'Safe'),
            'badge_4_label' => Setting::get('about_badge_4_label', 'Packing & Shipping'),
        ];

        $cta = [
            'badge' => Setting::get('cta_badge', 'Get in Touch'),
            'title' => Setting::get('cta_title', 'Looking for a Specific Model?'),
            'subtitle' => Setting::get('cta_subtitle', 'Koi khaas diecast chahiye? Message karein — main aap ke liye dhoondh dunga.'),
            'btn_whatsapp' => Setting::get('cta_btn_whatsapp', 'WhatsApp Us'),
            'btn_email' => Setting::get('cta_btn_email', 'Email'),
        ];

        $footer = [
            'description' => Setting::get('footer_description', "Pakistan's trusted destination for premium Hot Wheels and diecast collectibles."),
            'copyright' => Setting::get('footer_copyright', Setting::storeName() . '. All rights reserved.'),
            'shop_heading' => Setting::get('footer_shop_heading', 'Shop'),
            'contact_heading' => Setting::get('footer_contact_heading', 'Contact'),
            'link_1' => Setting::get('footer_link_1', 'Categories'),
            'link_2' => Setting::get('footer_link_2', 'Latest Arrivals'),
        ];

        return view('home', compact(
            'featuredProduct',
            'featuredProducts',
            'categories',
            'latestProducts',
            'activeOffers',
            'soldOfferItems',
            'featuredReviews',
            'reviewStats',
            'latestPosts',       // ✅ NAYA
            'totalProducts',
            'availableProducts',
            'totalCategories',
            'totalSold',
            'hero',
            'statsLabels',
            'store',
            'about',
            'cta',
            'footer'
        ));
    }
}