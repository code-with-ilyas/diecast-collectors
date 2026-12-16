<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['primaryImage', 'images', 'category', 'brand'])
            ->whereIn('status', ['available', 'sold']);

        // ===== SEARCH =====
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', "%{$search}%"))
                  ->orWhere('series', 'like', "%{$search}%");
            });
        }

        // ===== CATEGORY =====
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // ===== STATUS =====
        if ($request->filled('status') && in_array($request->status, ['available', 'sold'])) {
            $query->where('status', $request->status);
        }

        // ===== CONDITION =====
        if ($request->filled('condition') && array_key_exists($request->condition, Product::CONDITIONS)) {
            $query->where('condition', $request->condition);
        }

        // ===== BRAND (slug se; purani name wali links bhi chalen) =====
        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->brand)
                ->orWhere('name', $request->brand)
                ->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        // ===== SCALE =====
        if ($request->filled('scale')) {
            $query->where('scale', $request->scale);
        }

        // ===== PRICE RANGE =====
        if ($request->filled('min_price')) {
            $query->where('selling_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('selling_price', '<=', $request->max_price);
        }

        // ===== FEATURED ONLY =====
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // ===== ON OFFER ONLY =====
        if ($request->boolean('on_offer')) {
            $query->whereNotNull('discount_price')
                  ->whereColumn('discount_price', '<', 'selling_price');
        }

        // ===== IN STOCK ONLY (sirf jab customer khud choose kare — sold-out bhi list mein dikhta hai) =====
        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        // ===== SORT =====
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->latest();
        }

        // ===== PER PAGE =====
        $perPage = (int) $request->get('per_page', 12);
        if (!in_array($perPage, [12, 24, 48, 100])) {
            $perPage = 12;
        }

        $products = $query->paginate($perPage)->withQueryString();

        // ===== FILTER OPTIONS (for sidebar) =====
        $categories = Category::active()
            ->ordered()
            ->withCount(['products' => function ($q) {
                $q->whereIn('status', ['available', 'sold']);
            }])
            ->get();

        // Brands — brands table se (sirf woh jin ke products shop par hain)
        $brands = Brand::active()
            ->ordered()
            ->withCount(['products' => function ($q) {
                $q->whereIn('status', ['available', 'sold']);
            }])
            ->get()
            ->filter(fn ($brand) => $brand->products_count > 0)
            ->values();

        // SCALES — auto-populated from DB
        $scales = Product::whereIn('status', ['available', 'sold'])
            ->whereNotNull('scale')
            ->where('scale', '!=', '')
            ->select('scale')
            ->distinct()
            ->orderBy('scale')
            ->pluck('scale');

        // ===== STATS =====
        $totalProducts = Product::whereIn('status', ['available', 'sold'])->count();
        $availableCount = Product::where('status', 'available')->where('stock_quantity', '>', 0)->count();

        // ===== ACTIVE FILTERS COUNT =====
        $activeFiltersCount = collect([
            'search', 'category', 'status', 'condition', 'brand', 'scale',
            'min_price', 'max_price', 'featured', 'on_offer'
        ])->filter(fn($key) => $request->filled($key))->count();

        // ===== STORE INFO (ek hi source) =====
        $store = Setting::storeInfo();

        return view('public.shop', compact(
            'products',
            'categories',
            'brands',
            'scales',
            'totalProducts',
            'availableCount',
            'activeFiltersCount',
            'perPage',
            'sort',
            'store'
        ));
    }
}
