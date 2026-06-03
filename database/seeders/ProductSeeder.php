<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'img' => 'assets/pic1.jpg',
            'brand' => 'test',
            'title' => 'Test',
            'rating' => 4.5,
            'reviews' => 128,
            'sellPrice' => 1234,
            'orders' => 123,
            'mrp' => '77',
            'discount' => 16,
            'category' => 'men'
        ]);

        Product::create([
            'img' => 'assets/pic2.jpg',
            'brand' => 'test2',
            'title' => 'Test2',
            'rating' => 4.5,
            'reviews' => 128,
            'sellPrice' => 1234,
            'orders' => 123,
            'mrp' => '77',
            'discount' => 16,
            'category' => 'women'
        ]);
    }
}
