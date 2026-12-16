<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_shows_closed_notice(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Registration Band Hai');
    }

    public function test_posting_to_register_does_not_create_a_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->assertSame(0, User::count());
        $response->assertRedirect(route('login', absolute: false));
    }
}
