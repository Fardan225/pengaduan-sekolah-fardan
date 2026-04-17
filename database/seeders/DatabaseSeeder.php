<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create default siswa
        User::create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        // Create default categories
        $categories = ['Fasilitas', 'Keamanan', 'Kebersihan', 'Akademik', 'Lainnya'];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
