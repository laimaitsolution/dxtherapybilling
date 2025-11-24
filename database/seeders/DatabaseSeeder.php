<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@dxtherapy.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create default staff user
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@dxtherapy.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->command->info('Default users created:');
        $this->command->info('Admin: admin@dxtherapy.com / password');
        $this->command->info('Staff: staff@dxtherapy.com / password');
    }
}
