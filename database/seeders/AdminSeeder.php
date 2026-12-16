<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Admin account .env se banta hai — password kabhi code mein hardcode nahi hota.
 *
 * .env mein ye set karen:
 *   ADMIN_NAME="Faizan Diecasts Admin"
 *   ADMIN_EMAIL=admin@example.com
 *   ADMIN_PASSWORD=<mazboot password>
 *
 * Phir: php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $name = env('ADMIN_NAME', 'Admin');

        if (! $email || ! $password) {
            $this->command?->warn('AdminSeeder skip: .env mein ADMIN_EMAIL aur ADMIN_PASSWORD set karen, phir dobara chalayen.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->password = Hash::make($password);
        $admin->forceFill([
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
        $admin->save();

        $this->command?->info("Admin tayyar hai: {$email}");
    }
}
