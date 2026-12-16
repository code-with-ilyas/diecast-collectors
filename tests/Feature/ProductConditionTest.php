<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductConditionTest extends TestCase
{
    use RefreshDatabase;

    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Condition Test Car',
            'condition' => 'new',
            'cost_price' => 500,
            'selling_price' => 1000,
            'stock_quantity' => 3,
            'status' => 'available',
        ], $overrides);
    }

    public function test_loose_and_carded_conditions_are_accepted(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['loose', 'carded'] as $condition) {
            $this->actingAs($admin)
                ->post(route('admin.products.store'), $this->productPayload([
                    'name' => "Car {$condition}",
                    'condition' => $condition,
                ]))
                ->assertSessionHasNoErrors();

            $this->assertDatabaseHas('products', [
                'name' => "Car {$condition}",
                'condition' => $condition,
            ]);
        }
    }

    public function test_opened_and_invalid_conditions_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['opened', 'mint', ''] as $condition) {
            $this->actingAs($admin)
                ->post(route('admin.products.store'), $this->productPayload(['condition' => $condition]))
                ->assertSessionHasErrors('condition');
        }

        $this->assertSame(0, Product::count());
    }

    public function test_condition_labels_cover_new_values(): void
    {
        $this->assertSame('Loose', Product::factory()->condition('loose')->make()->condition_label);
        $this->assertSame('Carded', Product::factory()->condition('carded')->make()->condition_label);
        $this->assertSame(['new', 'used', 'loose', 'carded'], array_keys(Product::CONDITIONS));
    }

    public function test_shop_condition_filter_works_for_loose(): void
    {
        Product::factory()->condition('loose')->create(['name' => 'Loose Treasure Car']);
        Product::factory()->condition('carded')->create(['name' => 'Carded Treasure Car']);

        $this->get(route('shop.index', ['condition' => 'loose']))
            ->assertOk()
            ->assertSee('Loose Treasure Car')
            ->assertDontSee('Carded Treasure Car');
    }
}
