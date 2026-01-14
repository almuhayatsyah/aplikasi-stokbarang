<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Indomie Goreng', 'stock' => 100, 'purchase_price' => 2500, 'selling_price' => 3000],
            ['name' => 'Indomie Soto', 'stock' => 80, 'purchase_price' => 2500, 'selling_price' => 3000],
            ['name' => 'Coca Cola 330ml', 'stock' => 50, 'purchase_price' => 4000, 'selling_price' => 5000],
            ['name' => 'Aqua 600ml', 'stock' => 120, 'purchase_price' => 2000, 'selling_price' => 3000],
            ['name' => 'Gula Pasir 1kg', 'stock' => 30, 'purchase_price' => 15000, 'selling_price' => 18000],
            ['name' => 'Minyak Goreng 2L', 'stock' => 25, 'purchase_price' => 35000, 'selling_price' => 42000],
            ['name' => 'Beras Premium 5kg', 'stock' => 20, 'purchase_price' => 65000, 'selling_price' => 75000],
            ['name' => 'Teh Botol Sosro', 'stock' => 60, 'purchase_price' => 3500, 'selling_price' => 4500],
            ['name' => 'Kopi Kapal Api', 'stock' => 90, 'purchase_price' => 1500, 'selling_price' => 2000],
            ['name' => 'Rokok Sampoerna Mild', 'stock' => 40, 'purchase_price' => 25000, 'selling_price' => 28000],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
