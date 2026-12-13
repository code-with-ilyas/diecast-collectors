<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Setting;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['primaryImage', 'images', 'category'])
            ->firstOrFail();

        // ✅ Reviews for this product
        $reviews = \App\Models\Review::approved()
            ->forProduct($product->id)
            ->latest()
            ->take(20)
            ->get();

        $reviewStats = [
            'total' => \App\Models\Review::approved()->forProduct($product->id)->count(),
            'avg_rating' => round(\App\Models\Review::approved()->forProduct($product->id)->avg('rating') ?? 0, 1),
        ];

        // Related products
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->with('primaryImage')
            ->take(4)
            ->get();

        // WhatsApp message
        $whatsappMessage = "Assalam-o-Alaikum! I want to order:\n\n" .
            "📦 *" . $product->name . "*\n" .
            "🔖 SKU: " . $product->sku . "\n" .
            "💰 Price: Rs " . number_format($product->final_price) . "\n" .
            "🔗 Link: " . route('products.show', $product->slug);

        // Store info
        $store = [
            'whatsapp' => \App\Models\Setting::get('store_whatsapp', '923491583681'),
            'email' => \App\Models\Setting::get('store_email', 'hello@diecastcollectors.pk'),
            'phone' => \App\Models\Setting::get('store_phone', '+92 349 1583681'),
        ];

       return view('public.product-detail', compact(  // ✅ Sahi
            'product',
            'relatedProducts',
            'whatsappMessage',
            'store',
            'reviews',        // ✅ NEW
            'reviewStats'     // ✅ NEW
        ));
    }

    private function buildWhatsappMessage(Product $product): string
    {
        // Use ASSET_URL or APP_URL
        $baseUrl = config('app.asset_url') ?? config('app.url');

        $message = "";

        // Image URL FIRST — sabse pehli line par (WhatsApp clickable banata hai)
        if ($product->primaryImage) {
            $imageUrl = rtrim($baseUrl, '/') . '/storage/' . $product->primaryImage->image_path;
            $message .= $imageUrl . PHP_EOL . PHP_EOL;
        }

        $message .= "Assalam-o-Alaikum!" . PHP_EOL . PHP_EOL;
        $message .= "Product: " . $product->name . PHP_EOL;
        $message .= "Price: Rs " . number_format($product->final_price) . PHP_EOL;

        if ($product->sku) {
            $message .= "SKU: " . $product->sku . PHP_EOL;
        }

        // Product URL — alag line par
        $productUrl = rtrim($baseUrl, '/') . '/product/' . $product->slug;
        $message .= PHP_EOL . $productUrl . PHP_EOL;

        $message .= PHP_EOL . "Kya yeh available hai?";

        return $message;
    }
}
