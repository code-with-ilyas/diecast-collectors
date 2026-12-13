<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['primaryImage', 'category'])
            ->whereIn('status', ['available', 'sold']);

        // ===== SEARCH =====
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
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
        if ($request->filled('condition') && in_array($request->condition, ['new', 'used', 'opened'])) {
            $query->where('condition', $request->condition);
        }

        // ✅ BRAND (NEW)
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // ✅ SCALE (NEW)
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

        // ✅ FEATURED ONLY (NEW)
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // ✅ ON OFFER ONLY (NEW)
        if ($request->boolean('on_offer')) {
            $query->whereNotNull('discount_price')
                  ->whereColumn('discount_price', '<', 'selling_price');
        }

        // ✅ IN STOCK ONLY (NEW — default ON)
        if ($request->boolean('in_stock', true)) {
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

        // ===== PER PAGE (NEW) =====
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

        // ✅ BRANDS — auto-populated from DB
        $brands = Product::whereIn('status', ['available', 'sold'])
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        // ✅ SCALES — auto-populated from DB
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

        // ===== STORE INFO =====
        $store = [
            'whatsapp' => Setting::get('store_whatsapp', '923491583681'),
            'email' => Setting::get('store_email', 'hello@diecastcollectors.pk'),
            'phone' => Setting::get('store_phone', '+92 349 1583681'),
        ];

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