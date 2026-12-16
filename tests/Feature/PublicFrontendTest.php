<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Offer;
use App\Models\OfferItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Phase 2 (Design C frontend) ke tests:
 * shared layout, brand naam settings se, shop filters, product page ke
 * dono order buttons, sold-out behaviour, custom 404, social links.
 */
class PublicFrontendTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attrs = []): Product
    {
        $product = Product::factory()->create(array_merge([
            'name' => 'Mini GT Nissan GT-R R34',
            'sku' => 'FD-0001',
            'selling_price' => 4500,
            'discount_price' => null,
            'stock_quantity' => 5,
            'status' => 'available',
            'condition' => 'carded',
            'scale' => '1:64',
        ], $attrs));

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/gtr.jpg',
            'thumbnail_path' => 'products/thumbs/gtr.jpg',
            'is_primary' => true,
        ]);

        return $product->fresh(['primaryImage', 'images', 'brand', 'category']);
    }

    public function test_home_renders_in_shared_layout_with_default_store_name(): void
    {
        $this->makeProduct();

        $response = $this->get(route('home'));

        $response->assertOk();
        // Brand naam settings default se: Faizan Diecasts (two-tone header: FAIZAN + DIECASTS)
        $response->assertSee('FAIZAN');
        $response->assertSee('DIECASTS');
        $response->assertSee('Faizan Diecasts — Diecast Cars Pakistan', false);
        // Floating WhatsApp button har page par
        $response->assertSee('https://wa.me/923491583681', false);
        // Home sections
        $response->assertSee('Latest Arrivals');
        $response->assertSee('Popular Collections');
    }

    public function test_store_name_comes_from_settings(): void
    {
        Setting::set('store_name', 'My Diecast Shop');

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('MY DIECAST');
        $response->assertSee('SHOP');
        $response->assertSee('My Diecast Shop — Diecast Cars Pakistan', false);
    }

    public function test_shop_filters_by_brand_condition_and_price(): void
    {
        $hotWheels = Brand::create(['name' => 'Hot Wheels', 'slug' => 'hot-wheels']);
        $miniGt = Brand::create(['name' => 'Mini GT', 'slug' => 'mini-gt']);

        $this->makeProduct(['name' => 'HW Porsche 911', 'sku' => 'FD-1001', 'brand_id' => $hotWheels->id, 'condition' => 'carded', 'selling_price' => 850]);
        $this->makeProduct(['name' => 'Mini GT Supra', 'sku' => 'FD-1002', 'brand_id' => $miniGt->id, 'condition' => 'loose', 'selling_price' => 3800]);

        // Brand filter
        $this->get(route('shop.index', ['brand' => 'mini-gt']))
            ->assertOk()
            ->assertSee('Mini GT Supra')
            ->assertDontSee('HW Porsche 911');

        // Condition filter
        $this->get(route('shop.index', ['condition' => 'loose']))
            ->assertOk()
            ->assertSee('Mini GT Supra')
            ->assertDontSee('HW Porsche 911');

        // Price filter
        $this->get(route('shop.index', ['max_price' => 1000]))
            ->assertOk()
            ->assertSee('HW Porsche 911')
            ->assertDontSee('Mini GT Supra');
    }

    public function test_shop_shows_sold_out_products_by_default_with_disabled_order(): void
    {
        $sold = $this->makeProduct(['name' => 'Sold Mazda RX-7', 'sku' => 'FD-2001', 'stock_quantity' => 0, 'status' => 'sold']);
        $this->makeProduct(['name' => 'Available Land Rover', 'sku' => 'FD-2002']);

        $response = $this->get(route('shop.index'));

        $response->assertOk();
        $response->assertSee('Sold Mazda RX-7');
        $response->assertSee('Sold Out');
        $response->assertSee('Available Land Rover');
        // Sold-out product ka order link shop par nahi hona chahiye
        $response->assertDontSee(\App\Support\WhatsApp::productOrderUrl($sold), false);
    }

    public function test_product_page_has_both_order_buttons_and_photo_link(): void
    {
        $product = $this->makeProduct();

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk();
        // WhatsApp order (photo link ke sath)
        $response->assertSee('Order on WhatsApp');
        $response->assertSee('https://wa.me/923491583681?text=', false);
        $response->assertSee(urlencode('Photo: '), false);
        $response->assertSee(urlencode('Condition: Carded'), false);
        // Photo share button + us ka fallback data
        $response->assertSee('Photo ke sath order karen');
        $response->assertSee('id="photoShareBtn"', false);
        $response->assertSee('data-fallback-url="https://wa.me/923491583681?text=', false);
        // Specs + condition
        $response->assertSee('Product Code');
        $response->assertSee('FD-0001');
        $response->assertSee('Carded — sealed pack');
        // SEO/OG
        $response->assertSee('og:image', false);
        $response->assertSee('products/gtr.jpg', false);
    }

    public function test_sold_out_product_page_disables_order_buttons(): void
    {
        $product = $this->makeProduct(['stock_quantity' => 0, 'status' => 'sold']);

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk();
        $response->assertSee('Sold Out');
        $response->assertDontSee('id="photoShareBtn"', false);
        $response->assertDontSee(\App\Support\WhatsApp::productOrderUrl($product), false);
    }

    public function test_custom_404_page_renders(): void
    {
        $response = $this->get('/ye-page-nahi-hai');

        $response->assertNotFound();
        $response->assertSee('Ye page nahi mila');
        $response->assertSee(route('shop.index'), false);
    }

    public function test_offers_index_renders(): void
    {
        $product = $this->makeProduct();
        $offer = Offer::create([
            'title' => 'Eid Sale',
            'is_active' => true,
        ]);
        OfferItem::create([
            'offer_id' => $offer->id,
            'product_id' => $product->id,
            'original_price' => 4500,
            'offer_price' => 3600,
            'is_sold' => false,
        ]);

        $this->get(route('offers.index'))
            ->assertOk()
            ->assertSee('Eid Sale')
            ->assertSee('Mini GT Nissan GT-R R34');

        $this->get(route('offers.show', $offer->slug))
            ->assertOk()
            ->assertSee('Rs 3,600');
    }

    public function test_social_links_hidden_when_empty_and_shown_when_set(): void
    {
        // Khali: footer mein koi social link nahi
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('facebook.com/', false)
            ->assertDontSee('instagram.com/', false);

        Setting::set('facebook_url', 'https://facebook.com/faizandiecasts');
        Setting::set('instagram_url', 'https://instagram.com/faizandiecasts');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://facebook.com/faizandiecasts', false)
            ->assertSee('https://instagram.com/faizandiecasts', false);
    }

    public function test_admin_can_save_social_links_and_store_name(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'store_name' => 'Faizan Diecasts',
                'facebook_url' => 'https://facebook.com/faizandiecasts',
                'instagram_url' => 'https://instagram.com/faizandiecasts',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertSame('https://facebook.com/faizandiecasts', Setting::get('facebook_url'));
        $this->assertSame('https://instagram.com/faizandiecasts', Setting::get('instagram_url'));
        $this->assertSame('Faizan Diecasts', Setting::storeName());
    }

    public function test_admin_social_links_must_be_valid_urls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'facebook_url' => 'ye-url-nahi-hai',
            ])
            ->assertSessionHasErrors('facebook_url');
    }

    public function test_blog_pages_render_in_new_layout(): void
    {
        \App\Models\Post::create([
            'title' => 'Diecast Care Guide',
            'slug' => 'diecast-care-guide',
            'excerpt' => 'Apni collection ki hifazat karen',
            'content' => '<p>Diecast cars ko dhool se bachayen.</p>',
            'author' => 'Faizan',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Diecast Care Guide')
            ->assertSee('https://wa.me/923491583681', false);

        $this->get(route('blog.show', 'diecast-care-guide'))
            ->assertOk()
            ->assertSee('Diecast Care Guide')
            ->assertSee('Diecast cars ko dhool se bachayen', false);
    }

    public function test_guest_sees_admin_login_link_in_header(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        // Header wala login link (aria-label sirf header link par hai)
        $response->assertSee('aria-label="Admin Login"', false);
        $response->assertSee(route('login'), false);
        $response->assertDontSee('aria-label="Admin Dashboard"', false);
    }

    public function test_admin_sees_dashboard_link_in_header(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('home'));

        $response->assertOk();
        $response->assertSee('aria-label="Admin Dashboard"', false);
        $response->assertSee(route('dashboard'), false);
        $response->assertDontSee('aria-label="Admin Login"', false);
    }
}
