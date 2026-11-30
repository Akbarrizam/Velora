<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User (untuk akses Filament /admin)
        User::firstOrCreate(
            ['email' => 'admin@toko.com'],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Customer User (untuk belanja & auth Breeze)
        User::firstOrCreate(
            ['email' => 'customer@toko.com'],
            [
                'name' => 'Budi Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // 3. Sample Kategori & Produk
        $categoriesData = [
            [
                'name' => 'Elektronik',
                'products' => [
                    [
                        'name' => 'Wireless Mechanical Keyboard',
                        'price' => 750000,
                        'stock' => 25,
                        'description' => 'Keyboard mekanik nirkabel dengan switch responsif dan lampu RGB.',
                    ],
                    [
                        'name' => 'Mouse Gaming Ergonomis',
                        'price' => 320000,
                        'stock' => 40,
                        'description' => 'Mouse gaming dengan sensor presisi tinggi dan desain nyaman di tangan.',
                    ],
                ],
            ],
            [
                'name' => 'Pakaian & Fashion',
                'products' => [
                    [
                        'name' => 'Kaos Polos Cotton Combed 30s',
                        'price' => 65000,
                        'stock' => 100,
                        'description' => 'Kaos bahan katun adem dan nyaman digunakan sehari-hari.',
                    ],
                    [
                        'name' => 'Jaket Hoodie Fleece',
                        'price' => 185000,
                        'stock' => 30,
                        'description' => 'Jaket hoodie hangat dengan bahan fleece berkualitas premium.',
                    ],
                ],
            ],
            [
                'name' => 'Aksesoris & Gadget',
                'products' => [
                    [
                        'name' => 'Stand Laptop Aluminium Foldable',
                        'price' => 125000,
                        'stock' => 50,
                        'description' => 'Stand laptop portable bahan aluminium kuat dan bisa dilipat.',
                    ],
                ],
            ],
        ];

        foreach ($categoriesData as $data) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'is_active' => true,
                ]
            );

            foreach ($data['products'] as $item) {
                Product::firstOrCreate(
                    ['slug' => Str::slug($item['name'])],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'stock' => $item['stock'],
                        'description' => $item['description'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
