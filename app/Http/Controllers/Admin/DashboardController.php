<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Offer;
use App\Models\OfferItem;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Top Stat Cards =====
        $stats = [
            'total_products' => Product::count(),
            'available_products' => Product::where('status', 'available')->where('stock_quantity', '>', 0)->count(),
            'sold_products' => Product::where('status', 'sold')->count(),
            'total_categories' => Category::count(),

            'total_sales_amount' => (float) Sale::sum('total_amount'),
            'total_profit' => (float) Sale::sum('net_profit'),
            'total_sales_count' => Sale::count(),
            'today_sales_amount' => (float) Sale::whereDate('sale_date', today())->sum('total_amount'),
            'today_sales_count' => Sale::whereDate('sale_date', today())->count(),

            // ✅ Purchases — now with correct fields
            'total_purchases_amount' => (float) Purchase::sum('total_amount'),
            'total_purchases_count' => Purchase::count(),
            'total_purchases_items' => (int) Purchase::sum('total_items'),
            'today_purchases_amount' => (float) Purchase::whereDate('purchase_date', today())->sum('total_amount'),
            'month_purchases_amount' => (float) Purchase::whereMonth('purchase_date', now()->month)
                ->whereYear('purchase_date', now()->year)
                ->sum('total_amount'),

            // Net = Sales - Purchases
            'net_income' => (float) Sale::sum('total_amount') - (float) Purchase::sum('total_amount'),

            'total_offers' => Offer::count(),
            'live_offers' => Offer::active()->count(),
            'offer_items_total' => OfferItem::count(),
            'offer_items_sold' => OfferItem::where('is_sold', true)->count(),
        ];

        // ===== Sales — Last 7 Days =====
        $salesChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesChart[] = [
                'label' => $date->format('D'),
                'amount' => (float) Sale::whereDate('sale_date', $date)->sum('total_amount'),
            ];
        }

        // ===== Purchases — Last 7 Days =====
        $purchasesChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $purchasesChart[] = [
                'label' => $date->format('D'),
                'amount' => (float) Purchase::whereDate('purchase_date', $date)->sum('total_amount'),
            ];
        }

        // ===== Sales vs Purchases — Last 6 Months =====
        $monthlyChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyChart[] = [
                'label' => $month->format('M'),
                'sales' => (float) Sale::whereYear('sale_date', $month->year)
                    ->whereMonth('sale_date', $month->month)
                    ->sum('total_amount'),
                'purchases' => (float) Purchase::whereYear('purchase_date', $month->year)
                    ->whereMonth('purchase_date', $month->month)
                    ->sum('total_amount'),
            ];
        }

        // ===== Category-wise Products =====
        $categoryChart = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get()
            ->map(fn($c) => [
                'label' => $c->name,
                'count' => $c->products_count,
            ]);

        // ===== Top 5 Selling Products =====
        $topProducts = SaleItem::select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(total) as revenue'))
            ->with(['product.primaryImage', 'product.images'])
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // ===== Recent Sales =====
        $recentSales = Sale::latest()->take(5)->get();

        // ===== Recent Purchases =====
        $recentPurchases = Purchase::latest('purchase_date')
            ->withCount('items')
            ->take(5)
            ->get();

        // ===== Recent Offers =====
        $recentOffers = Offer::withCount([
            'items',
            'items as available_count' => fn($q) => $q->where('is_sold', false),
        ])->ordered()->take(3)->get();

        // ===== Low Stock Products =====
        $lowStockProducts = Product::where('status', 'available')
            ->where('stock_quantity', '<=', 3)
            ->where('stock_quantity', '>', 0)
            ->with(['primaryImage', 'images', 'category'])
            ->orderBy('stock_quantity')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'salesChart',
            'purchasesChart',
            'monthlyChart',
            'categoryChart',
            'topProducts',
            'recentSales',
            'recentPurchases',
            'recentOffers',
            'lowStockProducts'
        ));
    }
}