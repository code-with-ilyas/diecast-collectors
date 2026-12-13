<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function profit(Request $request)
    {
        // ===== Default Date Range — This Month =====
        $fromDate = $request->filled('from_date')
            ? Carbon::parse($request->from_date)->startOfDay()
            : now()->startOfMonth();

        $toDate = $request->filled('to_date')
            ? Carbon::parse($request->to_date)->endOfDay()
            : now()->endOfDay();

        // ===== Stats =====
        $salesQuery = Sale::whereBetween('sale_date', [$fromDate, $toDate]);
        $purchasesQuery = Purchase::whereBetween('purchase_date', [$fromDate, $toDate]);

        $stats = [
            'total_sales' => (float) (clone $salesQuery)->sum('total_amount'),
            'total_cost' => (float) (clone $salesQuery)->sum('total_cost'),
            'gross_profit' => (float) (clone $salesQuery)->sum('total_profit'),
            'net_profit' => (float) (clone $salesQuery)->sum('net_profit'),
            'total_purchases' => (float) (clone $purchasesQuery)->sum('total_amount'),
            'total_discount' => (float) (clone $salesQuery)->sum('discount'),
            'sales_count' => (clone $salesQuery)->count(),
            'purchases_count' => (clone $purchasesQuery)->count(),
            'avg_sale' => (float) (clone $salesQuery)->avg('total_amount') ?: 0,
        ];

        // Net income = sales - purchases (actual cash flow)
        $stats['net_income'] = $stats['total_sales'] - $stats['total_purchases'];
        $stats['profit_margin'] = $stats['total_sales'] > 0
            ? round(($stats['net_profit'] / $stats['total_sales']) * 100, 1)
            : 0;

        // ===== Daily Chart =====
        $dailyChart = [];
        $cursor = $fromDate->copy();
        // Limit to 90 days max to prevent huge arrays
        $maxDays = 90;
        $daysDiff = $fromDate->diffInDays($toDate);
        if ($daysDiff > $maxDays) {
            $cursor = $toDate->copy()->subDays($maxDays);
        }
        while ($cursor->lte($toDate)) {
            $daySales = Sale::whereDate('sale_date', $cursor)->sum('total_amount');
            $dayPurchases = Purchase::whereDate('purchase_date', $cursor)->sum('total_amount');
            $dailyChart[] = [
                'label' => $cursor->format('d M'),
                'sales' => (float) $daySales,
                'purchases' => (float) $dayPurchases,
            ];
            $cursor->addDay();
        }

        // ===== Monthly Chart — last 12 months =====
        $monthlyChart = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyChart[] = [
                'label' => $month->format('M Y'),
                'sales' => (float) Sale::whereYear('sale_date', $month->year)
                    ->whereMonth('sale_date', $month->month)
                    ->sum('total_amount'),
                'purchases' => (float) Purchase::whereYear('purchase_date', $month->year)
                    ->whereMonth('purchase_date', $month->month)
                    ->sum('total_amount'),
            ];
        }

        // ===== Top Profitable Products (in date range) =====
        $topProducts = SaleItem::select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('SUM(cost_price * quantity) as total_cost'),
                DB::raw('SUM(profit) as total_profit')
            )
            ->with('product.primaryImage')
            ->whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$fromDate, $toDate]))
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_profit')
            ->take(10)
            ->get();

        // ===== Category-wise Profit =====
        $categoryProfit = SaleItem::select(
                'products.category_id',
                DB::raw('SUM(sale_items.profit) as total_profit'),
                DB::raw('SUM(sale_items.total) as revenue')
            )
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$fromDate, $toDate]))
            ->groupBy('products.category_id')
            ->orderByDesc('total_profit')
            ->get()
            ->map(function ($item) {
                $cat = Category::find($item->category_id);
                return [
                    'label' => $cat?->name ?? 'Uncategorized',
                    'profit' => (float) $item->total_profit,
                    'revenue' => (float) $item->revenue,
                ];
            });

        // ===== Sales History (paginated) =====
        $salesList = (clone $salesQuery)
            ->withCount('items')
            ->latest('sale_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.profit', compact(
            'stats',
            'dailyChart',
            'monthlyChart',
            'topProducts',
            'categoryProfit',
            'salesList',
            'fromDate',
            'toDate'
        ));
    }
}