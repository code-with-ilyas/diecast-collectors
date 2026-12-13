<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage'])->withCount('images');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::active()->ordered()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'series' => 'nullable|string|max:255',
            'scale' => 'nullable|string|max:50',
            'condition' => 'required|in:new,used,opened',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:selling_price',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|in:available,reserved,sold',
            'is_featured' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['sku'] = 'HW-' . strtoupper(Str::random(8));
        $validated['is_featured'] = $request->boolean('is_featured');

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Product::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        DB::transaction(function () use ($validated, $request) {
            $product = Product::create($validated);

            // ✅ Upload images — public/storage method
            if ($request->hasFile('images')) {
                $destinationPath = public_path('storage/products');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . uniqid() . '_' . $index . '.' . $image->getClientOriginalExtension();
                    $image->move($destinationPath, $filename);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'products/' . $filename,
                        'alt_text' => $product->name,
                        'sort_order' => $index,
                        'is_primary' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * ✅ Gallery Page — dedicated page with all product images
     */
    public function gallery(Product $product)
    {
        $product->load(['category', 'images' => function ($q) {
            $q->orderBy('is_primary', 'desc')->orderBy('sort_order');
        }]);

        return view('admin.products.gallery', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = Category::active()->ordered()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:255',
            'series' => 'nullable|string|max:255',
            'scale' => 'nullable|string|max:50',
            'condition' => 'required|in:new,used,opened',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:selling_price',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|in:available,reserved,sold',
            'is_featured' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:product_images,id',
            // ✅ NEW: Primary image + Sort order
            'primary_image_id' => 'nullable|exists:product_images,id',
            'sort_orders' => 'nullable|array',
            'sort_orders.*' => 'integer|min:0',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        // Update slug if name changed
        if ($product->name !== $validated['name']) {
            $newSlug = Str::slug($validated['name']);
            $originalSlug = $newSlug;
            $counter = 1;
            while (Product::where('slug', $newSlug)->where('id', '!=', $product->id)->exists()) {
                $newSlug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $newSlug;
        }

        DB::transaction(function () use ($validated, $request, $product) {
            $product->update($validated);

            // Delete selected images
            if ($request->filled('delete_images')) {
                $imagesToDelete = ProductImage::whereIn('id', $request->delete_images)
                    ->where('product_id', $product->id)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    $oldPath = public_path('storage/' . $img->image_path);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                    $img->delete();
                }
            }

            // ✅ Set primary image (radio button se)
            if ($request->filled('primary_image_id')) {
                $primaryId = $request->primary_image_id;
                // Ensure this image belongs to current product
                if ($product->images()->where('id', $primaryId)->exists()) {
                    $product->images()->update(['is_primary' => false]);
                    $product->images()->where('id', $primaryId)->update(['is_primary' => true]);
                }
            }

            // ✅ Sort orders update
            if ($request->filled('sort_orders')) {
                foreach ($request->sort_orders as $imgId => $sortOrder) {
                    $product->images()->where('id', $imgId)->update(['sort_order' => (int) $sortOrder]);
                }
            }

            // ✅ Upload new images — public/storage method
            if ($request->hasFile('images')) {
                $destinationPath = public_path('storage/products');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                $maxSort = $product->images()->max('sort_order') ?? -1;
                $hasPrimary = $product->images()->where('is_primary', true)->exists();

                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . uniqid() . '_' . $index . '.' . $image->getClientOriginalExtension();
                    $image->move($destinationPath, $filename);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'products/' . $filename,
                        'alt_text' => $product->name,
                        'sort_order' => $maxSort + $index + 1,
                        'is_primary' => !$hasPrimary && $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            // Delete all image files
            foreach ($product->images as $image) {
                $oldPath = public_path('storage/' . $image->image_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $product->delete();
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
