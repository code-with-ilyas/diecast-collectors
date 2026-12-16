<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create
                            {--name= : Admin name}
                            {--email= : Admin email}
                            {--password= : Admin password}';

    protected $description = 'Create a new admin user for the Diecast Collectors admin panel';

    public function handle(): int
    {
        $name = $this->option('name') ?? $this->ask('Admin name', 'Faizan');
        $email = $this->option('email') ?? $this->ask('Admin email', 'admin@faizandiecasts.com');
        $password = $this->option('password') ?? $this->secret('Admin password (min 8 chars)');

        // Validate
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        // is_admin fillable nahi hai (security) — forceFill se set karo
        $user->forceFill([
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        $this->newLine();
        $this->info('✅ Admin user created successfully!');
        $this->newLine();
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $user->name],
                ['Email', $user->email],
                ['Admin', $user->is_admin ? 'Yes' : 'No'],
                ['Verified', $user->email_verified_at ? 'Yes' : 'No'],
            ]
        );
        $this->newLine();
        $this->line('🔐 Login URL: ' . url('/login'));
        $this->newLine();

        return self::SUCCESS;
    }
}