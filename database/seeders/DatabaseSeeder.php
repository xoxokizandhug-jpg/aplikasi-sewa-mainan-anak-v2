<?php

namespace Database\Seeders;

use App\Models\Category;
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
        // Categories
        $categories = ['Edukasi', 'Kendaraan', 'Boneka', 'Outdoor', 'Puzzle'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat],
                ['slug' => \Illuminate\Support\Str::slug($cat), 'description' => 'Kategori ' . $cat]
            );
        }

        // User
        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Regular User',
                'role' => 'user',
                'password' => bcrypt('password'), // Assuming default password
            ]
        );

        // Admin
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        // Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin User',
                'role' => 'super_admin',
                'password' => bcrypt('password'),
            ]
        );
    }
}
