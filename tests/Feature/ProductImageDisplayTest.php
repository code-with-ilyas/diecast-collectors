<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_display_image_falls_back_to_first_image_when_no_primary(): void
    {
        $product = Product::factory()->create();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/car.jpg',
            'thumbnail_path' => 'products/thumbs/car.jpg',
            'is_primary' => false,
        ]);

        $this->assertNull($product->primaryImage);
        $this->assertSame($image->id, $product->display_image?->id);
    }

    public function test_home_page_shows_real_photo_when_product_has_no_primary_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/car.jpg', 'fake-image-bytes');
        Storage::disk('public')->put('products/thumbs/car.jpg', 'fake-thumb-bytes');

        $product = Product::factory()->create(['is_featured' => true, 'status' => 'available']);
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/car.jpg',
            'thumbnail_path' => 'products/thumbs/car.jpg',
            'is_primary' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('products/car.jpg', false);
    }

    public function test_thumbnail_url_falls_back_to_main_image_when_thumbnail_file_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/car.jpg', 'fake-image-bytes');

        $product = Product::factory()->create();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/car.jpg',
            'thumbnail_path' => 'products/thumbs/missing.jpg',
            'is_primary' => true,
        ]);

        $this->assertSame($image->url, $image->thumbnail_url);
    }

    public function test_image_url_uses_request_host_not_app_url(): void
    {
        // Regression: Storage::url() APP_URL wala domain lagata tha. Local
        // machine par woh domain resolve na ho (maslan diecast-collectors.test
        // hosts mein na ho) to har photo toot jati thi, jabke site localhost
        // par khuli hoti thi. URL ab asset() se banta hai — jis address par
        // site khuli hai, photo bhi usi se aati hai.
        config(['app.url' => 'http://diecast-collectors.test']);

        $product = Product::factory()->create();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/photo.jpg',
            'is_primary' => true,
        ]);

        $this->assertStringEndsWith('/storage/products/photo.jpg', $image->url);
        $this->assertStringNotContainsString('diecast-collectors.test', $image->url);
        $this->assertStringNotContainsString('diecast-collectors.test', $image->thumbnail_url);
    }

    public function test_storage_fallback_route_serves_uploaded_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/car.jpg', 'fake-image-bytes');

        $response = $this->get('/storage/products/car.jpg')->assertOk();
        $this->assertSame('fake-image-bytes', $response->streamedContent());

        $this->get('/storage/products/missing.jpg')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }

    public function test_deleting_primary_image_promotes_next_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Promote Primary Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 2,
            'status' => 'available',
            'images' => [
                UploadedFile::fake()->image('first.jpg', 800, 600),
                UploadedFile::fake()->image('second.jpg', 800, 600),
            ],
        ])->assertSessionHasNoErrors();

        $product = Product::first();
        $primary = $product->images->firstWhere('is_primary', true);
        $second = $product->images->firstWhere('is_primary', false);
        $this->assertNotNull($primary);
        $this->assertNotNull($second);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Promote Primary Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 2,
            'status' => 'available',
            'delete_images' => [$primary->id],
        ])->assertSessionHasNoErrors();

        $this->assertTrue($second->refresh()->is_primary);
        $this->assertSame($second->id, $product->refresh()->display_image?->id);
    }

    public function test_repair_migration_sets_primary_for_products_missing_one(): void
    {
        $product = Product::factory()->create();
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/car.jpg',
            'is_primary' => false,
        ]);

        $migration = include database_path('migrations/2026_12_16_000006_repair_missing_primary_images.php');
        $migration->up();

        $this->assertTrue($image->refresh()->is_primary);
    }
}
