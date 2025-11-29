<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Admin BEKHOIR',
            'email' => 'admin@bekhoir.com',
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1',
            'role' => 'admin',
        ]);

        // Regular User
        User::create([
            'name' => 'User Demo',
            'email' => 'user@demo.com',
            'password' => Hash::make('user123'),
            'phone' => '089876543210',
            'address' => 'Jl. User No. 2',
            'role' => 'user',
        ]);

        // Categories
        $categories = [
            ['name' => 'Baju', 'description' => 'Koleksi baju muslim dan muslimah'],
            ['name' => 'Buku Mufradat', 'description' => 'Buku pembelajaran bahasa Arab'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Gamis Syari Dewasa',
                'description' => 'Gamis syari dengan bahan premium, nyaman dipakai',
                'price' => 250000,
                'stock' => 50,
                'is_best_seller' => true,
                'is_new' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Baju Koko Pria',
                'description' => 'Baju koko lengan panjang untuk pria',
                'price' => 150000,
                'stock' => 30,
                'is_best_seller' => false,
                'is_new' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Mufradat Dasar Level 1',
                'description' => 'Buku mufradat untuk pemula',
                'price' => 75000,
                'stock' => 100,
                'is_best_seller' => true,
                'is_new' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Mufradat Lanjutan Level 2',
                'description' => 'Buku mufradat untuk level menengah',
                'price' => 85000,
                'stock' => 80,
                'is_best_seller' => false,
                'is_new' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}