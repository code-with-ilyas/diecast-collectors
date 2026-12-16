<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferItem;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('items');

        if ($request->filled('from_date')) {
            $query->whereDate('sale_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('sale_date', '<=', $request->to_date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $sales = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total_sales' => Sale::sum('total_amount'),
            'total_profit' => Sale::sum('net_profit'),
            'total_items' => SaleItem::sum('quantity'),
            'today_sales' => Sale::whereDate('sale_date', today())->sum('total_amount'),
        ];

        return view('admin.sales.index', compact('sales', 'stats'));
    }

    public function create()
    {
        $products = Product::with('primaryImage')
            ->orderBy('name')
            ->get();

        return view('admin.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'sale_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.selling_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Stock race se bachne ke liye pehle tamam products ki rows lock karo,
                // phir locked (fresh) stock par validation karo.
                $products = $this->lockProducts(collect($validated['items'])->pluck('product_id')->all());

                // Ek hi product do lines mein ho to quantity jama karke check karo
                $requiredQty = collect($validated['items'])
                    ->groupBy('product_id')
                    ->map(fn ($lines) => $lines->sum('quantity'));

                foreach ($requiredQty as $productId => $quantity) {
                    $product = $products->get((int) $productId);

                    if ($product->stock_quantity <= 0) {
                        throw new \Exception("❌ OUT OF STOCK: '{$product->name}' ka stock 0 hai. Sale record nahi ho sakti. Pehle stock add karein.");
                    }

                    if ($product->stock_quantity < $quantity) {
                        throw new \Exception("❌ NOT ENOUGH STOCK: '{$product->name}' ka stock sirf {$product->stock_quantity} hai. Aap ne {$quantity} bechne ki koshish ki.");
                    }

                    if ($product->status === 'sold') {
                        throw new \Exception("❌ PRODUCT SOLD: '{$product->name}' already 'sold' mark hai. Sale record nahi ho sakti.");
                    }
                }

                $itemData = [];
                foreach ($validated['items'] as $item) {
                    $itemData[] = [
                        'product' => $products->get((int) $item['product_id']),
                        'quantity' => $item['quantity'],
                        'selling_price' => $item['selling_price'],
                    ];
                }

                $sale = Sale::create([
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'customer_address' => $validated['customer_address'] ?? null,
                    'sale_date' => $validated['sale_date'],
                    'discount' => $validated['discount'] ?? 0,
                    'notes' => $validated['notes'] ?? null,
                    'total_amount' => 0,
                    'total_cost' => 0,
                    'total_profit' => 0,
                    'net_profit' => 0,
                ]);

                $totalAmount = 0;
                $totalCost = 0;
                $totalProfit = 0;

                foreach ($itemData as $data) {
                    $product = $data['product'];
                    $quantity = $data['quantity'];
                    $sellingPrice = $data['selling_price'];

                    $total = $sellingPrice * $quantity;
                    $costTotal = $product->cost_price * $quantity;
                    $profit = $total - $costTotal;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'selling_price' => $sellingPrice,
                        'cost_price' => $product->cost_price,
                        'total' => $total,
                        'profit' => $profit,
                    ]);

                    // ✅ AUTO-MARK offer item as SOLD
                    OfferItem::where('product_id', $product->id)
                        ->where('is_sold', false)
                        ->update([
                            'is_sold' => true,
                            'sold_at' => now(),
                        ]);

                    $newStock = $product->stock_quantity - $quantity;
                    $product->stock_quantity = $newStock;

                    if ($newStock <= 0) {
                        $product->status = 'sold';
                    }

                    $product->save();

                    $totalAmount += $total;
                    $totalCost += $costTotal;
                    $totalProfit += $profit;
                }

                $sale->update([
                    'total_amount' => $totalAmount,
                    'total_cost' => $totalCost,
                    'total_profit' => $totalProfit,
                    'net_profit' => $totalProfit - ($validated['discount'] ?? 0),
                ]);
            });

            return redirect()->route('admin.sales.index')
                ->with('success', '✅ Sale recorded successfully! Stock updated. Related offer items auto-marked as SOLD.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product');
        return view('admin.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load('items');
        $products = Product::with('primaryImage')
            ->orderBy('name')
            ->get();

        return view('admin.sales.edit', compact('sale', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'sale_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.selling_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $sale) {
                // STEP 0: Purane + naye tamam products ki rows lock karo
                $productIds = $sale->items->pluck('product_id')
                    ->merge(collect($validated['items'])->pluck('product_id'))
                    ->all();
                $products = $this->lockProducts($productIds);

                // STEP 1: Restore old stock + UNSOLD old offer items (locked rows par)
                foreach ($sale->items as $oldItem) {
                    $product = $products->get((int) $oldItem->product_id);
                    if ($product) {
                        $product->stock_quantity += $oldItem->quantity;
                        if ($product->stock_quantity > 0 && $product->status === 'sold') {
                            $product->status = 'available';
                        }
                        $product->save();

                        // ✅ Undo sold status on old offer items
                        OfferItem::where('product_id', $product->id)
                            ->where('is_sold', true)
                            ->update([
                                'is_sold' => false,
                                'sold_at' => null,
                            ]);
                    }
                }

                // STEP 2: Delete old sale items
                $sale->items()->delete();

                // STEP 3: Validate new items stock (locked, restore ke baad wali values)
                $requiredQty = collect($validated['items'])
                    ->groupBy('product_id')
                    ->map(fn ($lines) => $lines->sum('quantity'));

                foreach ($requiredQty as $productId => $quantity) {
                    $product = $products->get((int) $productId);

                    if ($product->stock_quantity <= 0) {
                        throw new \Exception("❌ OUT OF STOCK: '{$product->name}' ka stock 0 hai.");
                    }

                    if ($product->stock_quantity < $quantity) {
                        throw new \Exception("❌ NOT ENOUGH STOCK: '{$product->name}' ka stock sirf {$product->stock_quantity} hai.");
                    }
                }

                $itemData = [];
                foreach ($validated['items'] as $item) {
                    $itemData[] = [
                        'product' => $products->get((int) $item['product_id']),
                        'quantity' => $item['quantity'],
                        'selling_price' => $item['selling_price'],
                    ];
                }

                // STEP 4: Update sale header
                $sale->update([
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'customer_address' => $validated['customer_address'] ?? null,
                    'sale_date' => $validated['sale_date'],
                    'discount' => $validated['discount'] ?? 0,
                    'notes' => $validated['notes'] ?? null,
                ]);

                // STEP 5: Create new items + reduce stock + auto-mark offer items
                $totalAmount = 0;
                $totalCost = 0;
                $totalProfit = 0;

                foreach ($itemData as $data) {
                    $product = $data['product'];
                    $quantity = $data['quantity'];
                    $sellingPrice = $data['selling_price'];

                    $total = $sellingPrice * $quantity;
                    $costTotal = $product->cost_price * $quantity;
                    $profit = $total - $costTotal;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'selling_price' => $sellingPrice,
                        'cost_price' => $product->cost_price,
                        'total' => $total,
                        'profit' => $profit,
                    ]);

                    // ✅ AUTO-MARK offer item as SOLD
                    OfferItem::where('product_id', $product->id)
                        ->where('is_sold', false)
                        ->update([
                            'is_sold' => true,
                            'sold_at' => now(),
                        ]);

                    $newStock = $product->stock_quantity - $quantity;
                    $product->stock_quantity = $newStock;

                    if ($newStock <= 0) {
                        $product->status = 'sold';
                    }

                    $product->save();

                    $totalAmount += $total;
                    $totalCost += $costTotal;
                    $totalProfit += $profit;
                }

                // STEP 6: Update sale totals
                $sale->update([
                    'total_amount' => $totalAmount,
                    'total_cost' => $totalCost,
                    'total_profit' => $totalProfit,
                    'net_profit' => $totalProfit - ($validated['discount'] ?? 0),
                ]);
            });

            return redirect()->route('admin.sales.index')
                ->with('success', '✅ Sale updated! Stock adjusted. Offer items synced.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            DB::transaction(function () use ($sale) {
                $products = $this->lockProducts($sale->items->pluck('product_id')->all());

                foreach ($sale->items as $item) {
                    $product = $products->get((int) $item->product_id);
                    if ($product) {
                        $newStock = $product->stock_quantity + $item->quantity;
                        $product->stock_quantity = $newStock;

                        if ($newStock > 0 && $product->status === 'sold') {
                            $product->status = 'available';
                        }

                        $product->save();

                        // ✅ Undo sold status — item back to offer
                        OfferItem::where('product_id', $product->id)
                            ->where('is_sold', true)
                            ->update([
                                'is_sold' => false,
                                'sold_at' => null,
                            ]);
                    }
                }
                $sale->delete();
            });

            return redirect()->route('admin.sales.index')
                ->with('success', '✅ Sale deleted! Stock restored. Offer items back to available.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Products ki rows lock karke id => Product map deta hai.
     * Id order mein lock karne se deadlock ka khatra kam hota hai.
     * Transaction ke andar hi call karna hai.
     */
    private function lockProducts(array $productIds)
    {
        $ids = collect($productIds)->map(fn ($id) => (int) $id)->unique()->sort()->values();

        return Product::whereIn('id', $ids)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }
}