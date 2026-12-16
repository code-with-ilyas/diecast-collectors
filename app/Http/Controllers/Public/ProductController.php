<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Support\WhatsApp;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['primaryImage', 'images', 'category', 'brand'])
            ->firstOrFail();

        // Reviews for this product
        $reviews = Review::approved()
            ->forProduct($product->id)
            ->latest()
            ->take(20)
            ->get();

        $reviewStats = [
            'total' => Review::approved()->forProduct($product->id)->count(),
            'avg_rating' => round(Review::approved()->forProduct($product->id)->avg('rating') ?? 0, 1),
        ];

        // Related products
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'brand'])
            ->latest()
            ->take(4)
            ->get();

        // Recently added (is product ke ilawa sab se naye available models)
        $recentProducts = Product::where('id', '!=', $product->id)
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'brand'])
            ->latest()
            ->take(4)
            ->get();

        // WhatsApp order — message mein product photo ka link bhi jata hai
        $whatsappMessage = WhatsApp::productOrderMessage($product);
        $whatsappOrderUrl = WhatsApp::productOrderUrl($product);

        // Store info (ek hi source)
        $store = Setting::storeInfo();

        return view('public.product-detail', compact(
            'product',
            'relatedProducts',
            'recentProducts',
            'whatsappMessage',
            'whatsappOrderUrl',
            'store',
            'reviews',
            'reviewStats'
        ));
    }
}
