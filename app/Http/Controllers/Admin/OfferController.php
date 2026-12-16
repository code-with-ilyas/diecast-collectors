<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\OfferItem;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = Offer::query()->withCount([
            'items',
            'items as sold_count' => fn($q) => $q->where('is_sold', true),
            'items as available_count' => fn($q) => $q->where('is_sold', false),
        ]);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            if ($request->status === 'active') $query->where('is_active', true);
            if ($request->status === 'inactive') $query->where('is_active', false);
        }

        $offers = $query->ordered()->paginate(15)->withQueryString();

        $stats = [
            'total' => Offer::count(),
            'live' => Offer::active()->count(),
            'items_total' => OfferItem::count(),
            'items_sold' => OfferItem::where('is_sold', true)->count(),
            'revenue' => SaleItem::whereHas('offerItem')->sum('total'),
        ];

        return view('admin.offers.index', compact('offers', 'stats'));
    }

    public function create()
    {
        $products = Product::with(['primaryImage', 'images', 'category'])
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.offers.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'badge_text' => 'nullable|string|max:50',
            'accent_color' => 'nullable|in:violet,cyan,emerald,amber,red',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.offer_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                $startsAt = $validated['starts_at'] ? \Carbon\Carbon::parse($validated['starts_at'])->startOfDay() : null;
                $endsAt = $validated['ends_at'] ? \Carbon\Carbon::parse($validated['ends_at'])->endOfDay() : null;

                $offer = Offer::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'badge_text' => $validated['badge_text'] ?? null,
                    'accent_color' => $validated['accent_color'] ?? 'violet',
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'is_active' => $request->boolean('is_active', true),
                    'is_featured' => $request->boolean('is_featured', false),
                    'sort_order' => $validated['sort_order'] ?? 0,
                ]);

                foreach ($validated['items'] as $index => $item) {
                    $product = Product::findOrFail($item['product_id']);
                    OfferItem::create([
                        'offer_id' => $offer->id,
                        'product_id' => $product->id,
                        'offer_price' => $item['offer_price'],
                        'original_price' => $product->selling_price,
                        'is_sold' => false,
                        'sort_order' => $index,
                    ]);
                }
            });

            return redirect()->route('admin.offers.index')
                ->with('success', '✅ Offer created successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit(Offer $offer)
    {
        $offer->load(['items.product.primaryImage', 'items.product.images']);

        $products = Product::with(['primaryImage', 'images', 'category'])
            ->where('status', 'available')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.offers.edit', compact('offer', 'products'));
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'badge_text' => 'nullable|string|max:50',
            'accent_color' => 'nullable|in:violet,cyan,emerald,amber,red',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);

        if (!empty($validated['starts_at'])) {
            $validated['starts_at'] = \Carbon\Carbon::parse($validated['starts_at'])->startOfDay();
        }
        if (!empty($validated['ends_at'])) {
            $validated['ends_at'] = \Carbon\Carbon::parse($validated['ends_at'])->endOfDay();
        }

        $offer->update($validated);

        if ($request->filled('new_items')) {
            foreach ($request->input('new_items') as $item) {
                if (empty($item['product_id'])) continue;
                $product = Product::find($item['product_id']);
                if (!$product) continue;
                if ($offer->items()->where('product_id', $product->id)->exists()) continue;

                OfferItem::create([
                    'offer_id' => $offer->id,
                    'product_id' => $product->id,
                    'offer_price' => $item['offer_price'] ?? $product->selling_price,
                    'original_price' => $product->selling_price,
                    'is_sold' => false,
                    'sort_order' => $offer->items()->count(),
                ]);
            }
        }

        return redirect()->route('admin.offers.index')
            ->with('success', '✅ Offer updated!');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('admin.offers.index')->with('success', '✅ Offer deleted!');
    }

    public function destroyItem(OfferItem $item)
    {
        if ($item->is_sold) {
            return back()->withErrors(['error' => '❌ Sold item delete nahi ho sakta.']);
        }
        $item->delete();
        return back()->with('success', '✅ Item removed!');
    }
}