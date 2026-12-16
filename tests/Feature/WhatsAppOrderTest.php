<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppOrderTest extends TestCase
{
    use RefreshDatabase;

    private function makeProductWithImage(): Product
    {
        $product = Product::factory()->create([
            'name' => 'Nissan Skyline GT-R',
            'sku' => 'HW-SKYLINE1',
            'selling_price' => 2500,
            'discount_price' => null,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/skyline.jpg',
            'thumbnail_path' => 'products/thumbs/skyline.jpg',
            'is_primary' => true,
        ]);

        return $product->fresh(['primaryImage', 'images']);
    }

    public function test_whatsapp_number_defaults_to_shop_number(): void
    {
        $this->assertSame('923491583681', Setting::whatsapp());
    }

    public function test_whatsapp_number_normalizes_local_format(): void
    {
        Setting::set('store_whatsapp', '03491583681');

        $this->assertSame('923491583681', Setting::whatsapp());
    }

    public function test_admin_changed_setting_overrides_default(): void
    {
        Setting::set('store_whatsapp', '923001234567');

        $this->assertSame('923001234567', Setting::whatsapp());
        $this->assertStringContainsString('923001234567', WhatsApp::chatUrl());
    }

    public function test_order_message_contains_product_details_and_photo_link(): void
    {
        $product = $this->makeProductWithImage();

        $message = WhatsApp::productOrderMessage($product);

        $this->assertStringContainsString('Assalamualaikum! I want to order this diecast car.', $message);
        $this->assertStringContainsString('Product: Nissan Skyline GT-R', $message);
        $this->assertStringContainsString('Product ID: HW-SKYLINE1', $message);
        $this->assertStringContainsString('Price: Rs. 2,500', $message);
        $this->assertStringContainsString('Link: ' . route('products.show', $product->slug), $message);
        $this->assertStringContainsString('Photo: ', $message);
        $this->assertStringContainsString('products/skyline.jpg', $message);
    }

    public function test_order_url_uses_shop_number_and_encoded_message(): void
    {
        $product = $this->makeProductWithImage();

        $url = WhatsApp::productOrderUrl($product);

        $this->assertStringStartsWith('https://wa.me/923491583681?text=', $url);
        $this->assertStringContainsString(urlencode('Photo: '), $url);
    }

    public function test_product_page_shows_whatsapp_order_link_with_photo(): void
    {
        $product = $this->makeProductWithImage();

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk();
        $response->assertSee('https://wa.me/923491583681?text=', false);
        $response->assertSee(urlencode('Photo: '), false);
    }
}
