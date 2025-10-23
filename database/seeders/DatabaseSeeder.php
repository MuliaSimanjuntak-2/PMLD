<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@autopentest.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+62812-3456-7890',
            'bio' => 'System Administrator for AutoPentest platform.',
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@autopentest.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '+62811-2233-4455',
            'bio' => 'Security enthusiast interested in penetration testing.',
        ]);

        // Create additional test users
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => false, // Inactive user for testing
        ]);

        // Seed pentest requests
        $this->call(PentestRequestSeeder::class);
    }
}
