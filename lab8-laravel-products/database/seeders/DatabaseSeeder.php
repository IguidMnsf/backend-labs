<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::firstOrCreate(['name' => 'Electronique']);
        $books = Category::firstOrCreate(['name' => 'Livres']);
        Product::firstOrCreate(['name' => 'Ordinateur portable Lenovo'], [
            'description' => 'Intel Core i7, RAM 16 Go, SSD 512 Go',
            'price' => 8500, 'quantity' => 10, 'category_id' => $electronics->id,
        ]);
        Product::firstOrCreate(['name' => 'Livre Laravel'], [
            'description' => 'Guide de developpement', 'price' => 49.90,
            'quantity' => 5, 'category_id' => $books->id,
        ]);
    }
}
