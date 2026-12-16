<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_is_admin_cannot_be_mass_assigned_on_create(): void
    {
        $user = User::create([
            'name' => 'Sneaky User',
            'email' => 'sneaky@example.com',
            'password' => 'password123',
            'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->isAdmin());
        $this->assertDatabaseHas('users', ['email' => 'sneaky@example.com', 'is_admin' => false]);
    }

    public function test_profile_update_cannot_set_is_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Updated Name',
            'email' => $user->email,
            'is_admin' => 1,
        ]);

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_non_admin_is_redirected_home_from_admin_area_without_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.index'))
            ->assertRedirect(route('home', absolute: false));

        $this->assertAuthenticatedAs($user);
    }
}
