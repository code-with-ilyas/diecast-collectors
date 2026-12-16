<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Phase 3: website ka naam "Faizan Diecasts" hai — har jagah yehi.
 * Purana default naam database mein ho to badal jaye,
 * lekin admin ka khud set kiya hua custom naam mehfooz rahe.
 */
class StoreNameRenameTest extends TestCase
{
    use RefreshDatabase;

    private function renameMigration(): object
    {
        return require database_path('migrations/2026_12_16_000004_rename_store_name_default.php');
    }

    public function test_default_store_name_is_faizan_diecasts(): void
    {
        $this->assertSame('Faizan Diecasts', Setting::DEFAULT_STORE_NAME);
        $this->assertSame('Faizan Diecasts', Setting::storeName());
    }

    public function test_migration_renames_old_default_store_name(): void
    {
        Setting::set('store_name', 'Diecast Collectors By Faizan');

        $this->renameMigration()->up();

        $this->assertSame('Faizan Diecasts', Setting::storeName());
    }

    public function test_migration_preserves_custom_store_name(): void
    {
        Setting::set('store_name', 'My Diecast Shop');

        $this->renameMigration()->up();

        $this->assertSame('My Diecast Shop', Setting::storeName());
    }

    public function test_seeder_renames_old_default_but_preserves_custom_name(): void
    {
        Setting::set('store_name', 'Diecast Collectors By Faizan');
        (new SettingSeeder())->run();
        $this->assertSame('Faizan Diecasts', Setting::storeName());

        Setting::set('store_name', 'My Diecast Shop');
        (new SettingSeeder())->run();
        $this->assertSame('My Diecast Shop', Setting::storeName());
    }

    public function test_admin_pages_show_faizan_diecasts_brand(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('FAIZAN')
            ->assertSee('DIECASTS')
            ->assertDontSee('Diecast Collectors By Faizan');
    }

    public function test_login_page_uses_faizan_diecasts_brand_and_local_image(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('FAIZAN');
        $response->assertSee('DIECASTS');
        // Bahar ki hotlinked photo nahi — local/asal product photo istemal hoti hai
        $response->assertDontSee('images.unsplash.com', false);
        $response->assertSee('login-hero.svg', false);
    }

    public function test_dashboard_charts_use_local_bundle_not_cdn(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        // Chart data JSON mein hai aur Chart.js CDN se nahi aata
        $response->assertSee('dashboard-chart-data', false);
        $response->assertSee('salesChart', false);
        $response->assertSee('monthlyChart', false);
        $response->assertSee('categoryChart', false);
        $response->assertDontSee('cdn.jsdelivr.net', false);
    }
}
