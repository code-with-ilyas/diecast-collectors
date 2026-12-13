<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('items');

        if ($request->filled('from_date')) {
            $query->whereDate('purchase_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('purchase_date', '<=', $request->to_date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('supplier_name', 'like', "%{$search}%")
                  ->orWhere('supplier_phone', 'like', "%{$search}%");
            });
        }

        $purchases = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total_purchases' => Purchase::sum('total_amount'),
            'total_items' => PurchaseItem::sum('quantity'),
            'today_purchases' => Purchase::whereDate('purchase_date', today())->sum('total_amount'),
            'month_purchases' => Purchase::whereMonth('purchase_date', now()->month)
                ->whereYear('purchase_date', now()->year)
                ->sum('total_amount'),
        ];

        return view('admin.purchases.index', compact('purchases', 'stats'));
    }

    public function create()
    {
        $products = Product::with('primaryImage')
            ->orderBy('name')
            ->get();

        return view('admin.purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'nullable|string|max:255',
            'supplier_phone' => 'nullable|string|max:20',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.cost_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $purchase = Purchase::create([
                    'supplier_name' => $validated['supplier_name'] ?? null,
                    'supplier_phone' => $validated['supplier_phone'] ?? null,
                    'purchase_date' => $validated['purchase_date'],
                    'notes' => $validated['notes'] ?? null,
                    'total_amount' => 0,
                    'total_items' => 0,
                ]);

                $totalAmount = 0;
                $totalItems = 0;

                foreach ($validated['items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    $total = $item['cost_price'] * $item['quantity'];

                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $item['quantity'],
                        'cost_price' => $item['cost_price'],
                        'total' => $total,
                    ]);

                    $totalAmount += $total;
                    $totalItems += $item['quantity'];
                }

                $purchase->update([
                    'total_amount' => $totalAmount,
                    'total_items' => $totalItems,
                ]);
            });

            return redirect()->route('admin.purchases.index')
                ->with('success', '✅ Purchase recorded successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('items.product');
        return view('admin.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        $purchase->load('items');
        $products = Product::with('primaryImage')
            ->orderBy('name')
            ->get();

        return view('admin.purchases.edit', compact('purchase', 'products'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_name' => 'nullable|string|max:255',
            'supplier_phone' => 'nullable|string|max:20',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.cost_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $purchase) {
                // Update header
                $purchase->update([
                    'supplier_name' => $validated['supplier_name'] ?? null,
                    'supplier_phone' => $validated['supplier_phone'] ?? null,
                    'purchase_date' => $validated['purchase_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Delete old items
                $purchase->items()->delete();

                // Create new items
                $totalAmount = 0;
                $totalItems = 0;

                foreach ($validated['items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    $total = $item['cost_price'] * $item['quantity'];

                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $item['quantity'],
                        'cost_price' => $item['cost_price'],
                        'total' => $total,
                    ]);

                    $totalAmount += $total;
                    $totalItems += $item['quantity'];
                }

                // Update totals
                $purchase->update([
                    'total_amount' => $totalAmount,
                    'total_items' => $totalItems,
                ]);
            });

            return redirect()->route('admin.purchases.index')
                ->with('success', '✅ Purchase updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy(Purchase $purchase)
    {
        try {
            $purchase->delete();

            return redirect()->route('admin.purchases.index')
                ->with('success', '✅ Purchase record deleted! (Stock unaffected)');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}