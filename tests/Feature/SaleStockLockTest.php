<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleStockLockTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    private function salePayload(Product $product, int $quantity): array
    {
        return [
            'customer_name' => 'Test Customer',
            'sale_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'selling_price' => 1000,
                ],
            ],
        ];
    }

    public function test_oversell_is_blocked_and_stock_never_goes_negative(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 1]);

        // Pehli sale: stock 1 → kamyab, stock 0
        $this->actingAs($this->admin)
            ->post(route('admin.sales.store'), $this->salePayload($product, 1))
            ->assertSessionHas('success');

        $this->assertSame(0, $product->fresh()->stock_quantity);
        $this->assertSame('sold', $product->fresh()->status);

        // Dusri sale: stock nahi hai → reject, koi nayi sale record nahi
        $this->actingAs($this->admin)
            ->post(route('admin.sales.store'), $this->salePayload($product, 1))
            ->assertSessionHasErrors('error');

        $this->assertSame(0, $product->fresh()->stock_quantity);
        $this->assertSame(1, Sale::count());
    }

    public function test_duplicate_lines_cannot_oversell(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 3]);

        // Ek hi product do lines mein: 2 + 2 = 4 > stock 3 → reject
        $this->actingAs($this->admin)
            ->post(route('admin.sales.store'), [
                'customer_name' => 'Test Customer',
                'sale_date' => now()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2, 'selling_price' => 1000],
                    ['product_id' => $product->id, 'quantity' => 2, 'selling_price' => 1000],
                ],
            ])
            ->assertSessionHasErrors('error');

        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertSame(0, Sale::count());
    }

    public function test_sale_update_restores_and_reapplies_stock(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 5]);

        $this->actingAs($this->admin)->post(route('admin.sales.store'), $this->salePayload($product, 2));
        $sale = Sale::first();
        $this->assertSame(3, $product->fresh()->stock_quantity);

        // Quantity 2 → 4: stock 5 - 4 = 1
        $this->actingAs($this->admin)
            ->put(route('admin.sales.update', $sale), $this->salePayload($product, 4))
            ->assertSessionHas('success');

        $this->assertSame(1, $product->fresh()->stock_quantity);
    }

    public function test_sale_delete_restores_stock(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 2]);

        $this->actingAs($this->admin)->post(route('admin.sales.store'), $this->salePayload($product, 2));
        $sale = Sale::first();
        $this->assertSame(0, $product->fresh()->stock_quantity);
        $this->assertSame('sold', $product->fresh()->status);

        $this->actingAs($this->admin)
            ->delete(route('admin.sales.destroy', $sale))
            ->assertSessionHas('success');

        $this->assertSame(2, $product->fresh()->stock_quantity);
        $this->assertSame('available', $product->fresh()->status);
    }
}
