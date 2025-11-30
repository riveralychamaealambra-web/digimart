<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([

            [
                'name' => 'Smartwatch Series 5',
                'category' => 'Wearables',
                'price' => 8999.00,
                'image' => 'images/product-3.png',
                'description' => 'Fitness tracking smartwatch with AMOLED display.',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'category' => 'Accessories',
                'price' => 2499.00,
                'image' => 'images/product-4.png',
                'description' => 'RGB mechanical keyboard with blue switches.',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'category' => 'Audio',
                'price' => 1999.00,
                'image' => 'images/product-5.png',
                'description' => 'Portable Bluetooth speaker with deep bass.',
            ],
            [
                'name' => 'DSLR Camera',
                'category' => 'Cameras',
                'price' => 35499.00,
                'image' => 'images/product-6.png',
                'description' => 'Professional DSLR camera for photography lovers.',
            ],
            [
                'name' => 'Gaming Mouse',
                'category' => 'Accessories',
                'price' => 1299.00,
                'image' => 'images/product-7.png',
                'description' => 'High-precision RGB gaming mouse.',
            ],
            [
                'name' => '4K Smart TV',
                'category' => 'Electronics',
                'price' => 25999.00,
                'image' => 'images/product-8.png',
                'description' => 'Ultra HD 4K TV with HDR support.',
            ],
            [
                'name' => 'Tablet Pro 11',
                'category' => 'Tablets',
                'price' => 18999.00,
                'image' => 'images/product-9.png',
                'description' => 'Premium 11-inch tablet for work and entertainment.',
            ],
            [
                'name' => 'Portable Hard Drive',
                'category' => 'Storage',
                'price' => 2199.00,
                'image' => 'images/product-11.png',
                'description' => '1TB external USB 3.0 hard drive.',
            ],
            [
                'name' => 'Gaming Chair',
                'category' => 'Furniture',
                'price' => 7499.00,
                'image' => 'images/product-12.png',
                'description' => 'Ergonomic gaming chair with adjustable armrests.',
            ],
            [
                'name' => 'Smart Home Camera',
                'category' => 'Home Security',
                'price' => 1599.00,
                'image' => 'images/product-13.png',
                'description' => 'WiFi smart home surveillance camera.',
            ],
        ]);
    }
}
