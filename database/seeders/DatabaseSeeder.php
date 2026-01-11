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
        // Seed roles and permissions
        $this->call(RolePermissionSeeder::class);

        // Create a test user with Super Admin role
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
        ]);
        $user->assignRole('Super Admin');
    }
}
