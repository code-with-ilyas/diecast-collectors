<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Tests public/uploads/avatars mein asal files banate hain — saaf kar do
        foreach (glob(public_path('uploads/avatars/*')) ?: [] as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    public function test_user_can_upload_avatar_and_file_is_saved(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('photo.jpg', 800, 600),
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'avatar-updated');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertStringStartsWith('uploads/avatars/', $user->avatar);
        $this->assertFileExists(public_path($user->avatar));
        $this->assertNotNull($user->avatar_url);
        $this->assertStringContainsString('/uploads/avatars/', $user->avatar_url);

        // Square crop: 400x400 hona chahiye
        $size = getimagesize(public_path($user->avatar));
        $this->assertSame(400, $size[0]);
        $this->assertSame(400, $size[1]);
    }

    public function test_avatar_upload_works_when_get_real_path_fails(): void
    {
        // Kuch Windows/Laragon setups par getRealPath() false deta hai;
        // pehle is se khaali path par "Path must not be empty" error aata tha.
        $fake = UploadedFile::fake()->image('photo.jpg', 600, 600);
        $file = new class($fake->getPathname(), 'photo.jpg', 'image/jpeg', null, true) extends UploadedFile
        {
            public function getRealPath(): string|false
            {
                return false;
            }
        };

        $path = app(ImageOptimizer::class)->storeAvatar($file);

        $this->assertFileExists(public_path($path));
        $size = getimagesize(public_path($path));
        $this->assertSame(400, $size[0]);
        $this->assertSame(400, $size[1]);
    }

    public function test_replacing_avatar_deletes_old_file(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('first.jpg', 500, 500),
        ]);
        $oldPath = $user->refresh()->avatar;

        $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('second.png', 500, 500),
        ]);

        $user->refresh();
        $this->assertNotSame($oldPath, $user->avatar);
        $this->assertFileDoesNotExist(public_path($oldPath));
        $this->assertFileExists(public_path($user->avatar));
    }

    public function test_invalid_file_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/profile')->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('avatar');
        $this->assertNull($user->refresh()->avatar);
    }

    public function test_oversized_image_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/profile')->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('big.jpg', 100, 100)->size(11000),
        ]);

        $response->assertSessionHasErrors('avatar');
        $this->assertNull($user->refresh()->avatar);
    }

    public function test_typical_phone_photo_over_2mb_is_accepted(): void
    {
        // Regression: limit 2MB thi, mobile ki aam photo (3-6MB) reject ho
        // jati thi aur profile photo kabhi save nahi hoti thi.
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('phone.jpg', 1200, 900)->size(5000),
        ]);

        $response->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'avatar-updated');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertFileExists(public_path($user->avatar));
    }

    public function test_avatar_validation_message_is_clear(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $file = UploadedFile::fake()->create('photo.jpg', 11000, 'image/jpeg');

        $this->actingAs($user)
            ->from('/profile')
            ->post('/profile/avatar', ['avatar' => $file])
            ->assertSessionHasErrors([
                'avatar' => 'Photo 10MB se bari hai. Is se chhoti photo chunen.',
            ]);
    }

    public function test_user_can_remove_avatar(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('photo.jpg', 400, 400),
        ]);
        $path = $user->refresh()->avatar;

        $response = $this->actingAs($user)->delete('/profile/avatar');

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'avatar-removed');

        $this->assertNull($user->refresh()->avatar);
        $this->assertNull($user->avatar_url);
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_profile_page_shows_avatar_and_header_card(): void
    {
        $user = User::factory()->create(['name' => 'Faizan Niaz']);

        $this->actingAs($user)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('photo.jpg', 400, 400),
        ]);
        $user->refresh();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk()
            ->assertSee('Profile Photo')
            ->assertSee('Member since')
            ->assertSee($user->avatar_url, false);
    }

    public function test_profile_page_shows_initials_when_no_avatar(): void
    {
        $user = User::factory()->create(['name' => 'Faizan Niaz']);

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk()->assertSee('FN');
        $this->assertSame('FN', $user->initials);
        $this->assertNull($user->avatar_url);
    }

    public function test_avatar_save_button_is_not_disabled_by_preview(): void
    {
        // Regression: save button preview (JS) par disabled tha; JS na chale
        // to photo kabhi save nahi hoti thi. Button hamesha enabled hona chahiye.
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk()
            ->assertSee('Photo Save Karen')
            ->assertDontSee('x-bind:disabled="!preview"', false);
    }

    public function test_guest_cannot_upload_avatar(): void
    {
        Storage::fake('public');

        $response = $this->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('photo.jpg', 100, 100),
        ]);

        $response->assertRedirect('/login');
    }

    public function test_avatar_is_not_mass_assignable(): void
    {
        $user = User::factory()->create();

        $user->fill(['avatar' => 'avatars/hacked.jpg', 'is_admin' => true]);

        $this->assertNull($user->avatar);
        $this->assertFalse((bool) $user->is_admin);
    }

    public function test_public_page_contains_favicon_links(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('favicon.svg', false)
            ->assertSee('favicon-32x32.png', false)
            ->assertSee('apple-touch-icon.png', false)
            ->assertSee('theme-color', false);
    }

    public function test_login_page_contains_favicon_links(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('favicon.svg', false)
            ->assertSee('theme-color', false);
    }

    public function test_favicon_svg_and_generator_script_exist(): void
    {
        // SVG repo mein hai; PNG/ICO `php scripts/generate-favicon.php` se bante hain
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertFileExists(base_path('scripts/generate-favicon.php'));
    }
}
