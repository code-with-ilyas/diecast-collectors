<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BrandMigrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Brands migration ka backfill sabit karo:
     * migration rollback karo, purane brand text ke sath products daalo,
     * dobara migrate karo — brands rows banni chahiyein aur products link hone chahiyein.
     */
    public function test_legacy_brand_text_is_migrated_to_brands_table(): void
    {
        $migrationFile = database_path('migrations/2026_12_16_000001_create_brands_table_and_link_products.php');
        $migration = require $migrationFile;

        // Purani halat par wapas jao (brand text column maujood)
        $migration->down();
        $this->assertTrue(Schema::hasColumn('products', 'brand'));
        $this->assertFalse(Schema::hasTable('brands'));

        $now = now();
        DB::table('products')->insert([
            [
                'name' => 'Legacy Car One', 'slug' => 'legacy-car-one', 'sku' => 'HW-LEGACY1',
                'brand' => 'Hot Wheels', 'condition' => 'new', 'cost_price' => 100,
                'selling_price' => 200, 'stock_quantity' => 1, 'status' => 'available',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'name' => 'Legacy Car Two', 'slug' => 'legacy-car-two', 'sku' => 'HW-LEGACY2',
                'brand' => 'Hot Wheels', 'condition' => 'used', 'cost_price' => 100,
                'selling_price' => 200, 'stock_quantity' => 1, 'status' => 'available',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'name' => 'Legacy Car Three', 'slug' => 'legacy-car-three', 'sku' => 'HW-LEGACY3',
                'brand' => 'Tomica', 'condition' => 'new', 'cost_price' => 100,
                'selling_price' => 200, 'stock_quantity' => 1, 'status' => 'available',
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'name' => 'No Brand Car', 'slug' => 'no-brand-car', 'sku' => 'HW-LEGACY4',
                'brand' => null, 'condition' => 'new', 'cost_price' => 100,
                'selling_price' => 200, 'stock_quantity' => 1, 'status' => 'available',
                'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // Migration dobara chalao
        $migration->up();

        $this->assertTrue(Schema::hasTable('brands'));
        $this->assertFalse(Schema::hasColumn('products', 'brand'));
        $this->assertSame(2, DB::table('brands')->count());
        $this->assertDatabaseHas('brands', ['name' => 'Hot Wheels', 'slug' => 'hot-wheels']);
        $this->assertDatabaseHas('brands', ['name' => 'Tomica', 'slug' => 'tomica']);

        $hotWheelsId = DB::table('brands')->where('slug', 'hot-wheels')->value('id');
        $this->assertSame($hotWheelsId, DB::table('products')->where('sku', 'HW-LEGACY1')->value('brand_id'));
        $this->assertSame($hotWheelsId, DB::table('products')->where('sku', 'HW-LEGACY2')->value('brand_id'));
        $this->assertNotNull(DB::table('products')->where('sku', 'HW-LEGACY3')->value('brand_id'));
        $this->assertNull(DB::table('products')->where('sku', 'HW-LEGACY4')->value('brand_id'));
    }
}
