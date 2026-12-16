<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        putenv('ADMIN_NAME');
        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');
        unset($_ENV['ADMIN_NAME'], $_ENV['ADMIN_EMAIL'], $_ENV['ADMIN_PASSWORD']);
        unset($_SERVER['ADMIN_NAME'], $_SERVER['ADMIN_EMAIL'], $_SERVER['ADMIN_PASSWORD']);

        parent::tearDown();
    }

    private function setAdminEnv(?string $email, ?string $password): void
    {
        foreach (['ADMIN_NAME' => 'Test Admin', 'ADMIN_EMAIL' => $email, 'ADMIN_PASSWORD' => $password] as $key => $value) {
            if ($value === null) {
                putenv($key);
                unset($_ENV[$key], $_SERVER[$key]);
            } else {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }

    public function test_admin_seeder_creates_admin_from_env(): void
    {
        $this->setAdminEnv('boss@faizandiecasts.pk', 'super-secret-password');

        (new AdminSeeder)->run();

        $admin = User::where('email', 'boss@faizandiecasts.pk')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertSame('Test Admin', $admin->name);
        $this->assertTrue(Hash::check('super-secret-password', $admin->password));
        $this->assertNotNull($admin->email_verified_at);
    }

    public function test_admin_seeder_is_idempotent(): void
    {
        $this->setAdminEnv('boss@faizandiecasts.pk', 'first-password');
        (new AdminSeeder)->run();

        $this->setAdminEnv('boss@faizandiecasts.pk', 'second-password');
        (new AdminSeeder)->run();

        $this->assertSame(1, User::where('email', 'boss@faizandiecasts.pk')->count());
        $this->assertTrue(Hash::check('second-password', User::where('email', 'boss@faizandiecasts.pk')->first()->password));
    }

    public function test_admin_seeder_without_env_creates_nothing(): void
    {
        $this->setAdminEnv(null, null);

        (new AdminSeeder)->run();

        $this->assertSame(0, User::count());
    }
}
