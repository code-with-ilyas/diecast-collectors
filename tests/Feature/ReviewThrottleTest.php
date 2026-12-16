<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_submissions_are_throttled_after_three_per_minute(): void
    {
        $product = Product::factory()->create();

        $payload = [
            'product_id' => $product->id,
            'customer_name' => 'Happy Customer',
            'rating' => 5,
            'message' => 'Bohat achi car hai!',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('reviews.store'), $payload)
                ->assertRedirect();
        }

        // Chauthi koshish par 429 (Too Many Requests)
        $this->post(route('reviews.store'), $payload)
            ->assertStatus(429);

        // Sirf 3 reviews record hui hongi, approval flow waisa hi hai (pending)
        $this->assertDatabaseCount('reviews', 3);
        $this->assertDatabaseHas('reviews', ['is_approved' => false]);
    }
}
