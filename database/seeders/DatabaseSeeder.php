<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // CATEGORY
        for ($i = 1; $i <= 5; $i++) {

            Category::create([
                'name' => 'Category ' . $i,
                'description' => 'Deskripsi Category ' . $i,
            ]);
        }

        // TAG
        for ($i = 1; $i <= 10; $i++) {

            Tag::create([
                'name' => 'Tag ' . $i,
            ]);
        }

        // PRODUCT
        for ($i = 1; $i <= 20; $i++) {

            $product = Product::create([
                'category_id' => rand(1,5),
                'name' => 'Produk ' . $i,
                'description' => 'Deskripsi produk ' . $i,
                'price' => rand(100000, 1000000),
                'stock' => rand(1,50),
                'is_active' => true,
            ]);

            $product->tags()->attach([
                rand(1,10),
                rand(1,10)
            ]);
        }
    }
}