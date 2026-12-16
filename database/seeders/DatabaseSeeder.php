<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Store settings (WhatsApp number waghera) + .env se admin
        $this->call([
            SettingSeeder::class,
            AdminSeeder::class,
        ]);

        // Demo user sirf local/testing mein — production mein kabhi nahi
        if (app()->environment(['local', 'testing'])) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}
