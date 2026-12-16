<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_brand_and_slug_is_generated(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.brands.store'), [
            'name' => 'Hot Wheels',
            'description' => 'Mattel ki mashhoor line',
            'sort_order' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.brands.index', absolute: false));
        $this->assertDatabaseHas('brands', [
            'name' => 'Hot Wheels',
            'slug' => 'hot-wheels',
        ]);
    }

    public function test_admin_can_update_brand(): void
    {
        $brand = Brand::factory()->create(['name' => 'Old Name']);

        $this->actingAs($this->admin)->put(route('admin.brands.update', $brand), [
            'name' => 'New Name',
            'sort_order' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('admin.brands.index', absolute: false));

        $this->assertDatabaseHas('brands', [
            'id' => $brand->id,
            'name' => 'New Name',
            'slug' => 'new-name',
        ]);
    }

    public function test_brand_delete_is_blocked_when_products_are_linked(): void
    {
        $brand = Brand::factory()->create();
        Product::factory()->create(['brand_id' => $brand->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.brands.destroy', $brand))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('brands', ['id' => $brand->id]);
    }

    public function test_brand_delete_succeeds_when_no_products_are_linked(): void
    {
        $brand = Brand::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.brands.destroy', $brand))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    public function test_product_belongs_to_brand(): void
    {
        $brand = Brand::factory()->create(['name' => 'Tomica']);
        $product = Product::factory()->create(['brand_id' => $brand->id]);

        $this->assertTrue($product->brand->is($brand));
        $this->assertSame('Tomica', $product->brand_name);
        $this->assertTrue($brand->products->contains($product));
    }

    public function test_shop_brand_filter_uses_slug(): void
    {
        $brand = Brand::factory()->create(['name' => 'Matchbox']);
        $matching = Product::factory()->create(['brand_id' => $brand->id, 'name' => 'Matchbox Special Car']);
        $other = Product::factory()->create(['name' => 'Unrelated Car']);

        $this->get(route('shop.index', ['brand' => 'matchbox']))
            ->assertOk()
            ->assertSee('Matchbox Special Car')
            ->assertDontSee('Unrelated Car');
    }

    public function test_shop_brand_filter_accepts_legacy_brand_name(): void
    {
        $brand = Brand::factory()->create(['name' => 'Matchbox']);
        Product::factory()->create(['brand_id' => $brand->id, 'name' => 'Legacy Link Car']);

        $this->get(route('shop.index', ['brand' => 'Matchbox']))
            ->assertOk()
            ->assertSee('Legacy Link Car');
    }

    public function test_guests_cannot_access_brand_admin(): void
    {
        $this->get(route('admin.brands.index'))->assertRedirect(route('login', absolute: false));
    }
}
