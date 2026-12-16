<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_image_upload_goes_to_public_disk_with_thumbnail(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        // 2000px chaudi image — resize honi chahiye
        $image = UploadedFile::fake()->image('car.jpg', 2000, 1200);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Upload Test Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 2,
            'status' => 'available',
            'images' => [$image],
        ])->assertSessionHasNoErrors();

        $productImage = ProductImage::first();

        $this->assertNotNull($productImage);
        Storage::disk('public')->assertExists($productImage->image_path);
        $this->assertNotNull($productImage->thumbnail_path);
        Storage::disk('public')->assertExists($productImage->thumbnail_path);

        // Dimensions check: main ≤1200px, thumbnail ≤400px
        $mainSize = getimagesize(Storage::disk('public')->path($productImage->image_path));
        $thumbSize = getimagesize(Storage::disk('public')->path($productImage->thumbnail_path));

        $this->assertLessThanOrEqual(1200, $mainSize[0]);
        $this->assertLessThanOrEqual(400, $thumbSize[0]);

        // URLs disk se bante hain
        $this->assertStringContainsString($productImage->image_path, $productImage->url);
        $this->assertStringContainsString($productImage->thumbnail_path, $productImage->thumbnail_url);
    }

    public function test_legacy_image_without_thumbnail_falls_back_to_full_url(): void
    {
        $product = Product::factory()->create();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/legacy-photo.jpg',
            'thumbnail_path' => null,
            'is_primary' => true,
        ]);

        $this->assertSame($image->url, $image->thumbnail_url);
        $this->assertStringContainsString('products/legacy-photo.jpg', $image->thumbnail_url);
    }

    public function test_deleting_product_image_removes_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Delete Image Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 2,
            'status' => 'available',
            'images' => [UploadedFile::fake()->image('car.jpg', 800, 600)],
        ]);

        $product = Product::first();
        $image = $product->images->first();
        $mainPath = $image->image_path;
        $thumbPath = $image->thumbnail_path;

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Delete Image Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 2,
            'status' => 'available',
            'delete_images' => [$image->id],
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($mainPath);
        Storage::disk('public')->assertMissing($thumbPath);
        $this->assertDatabaseMissing('product_images', ['id' => $image->id]);
    }
}
