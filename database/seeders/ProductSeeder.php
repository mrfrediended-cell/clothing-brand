<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'name' => 'Onyx Gold Hoodie',
            'price' => 250.00,
            'image_path' => 'assets/images/product_hoodie.png'
        ]);

        \App\Models\Product::create([
            'name' => 'Midnight Leather Jacket',
            'price' => 850.00,
            'image_path' => 'assets/images/product_jacket.png'
        ]);

        \App\Models\Product::create([
            'name' => 'Sovereign Watch',
            'price' => 1200.00,
            'image_path' => 'assets/images/product_watch.png'
        ]);
    }
}
