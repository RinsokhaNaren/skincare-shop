<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $serums = Category::where('slug','serums')->first();

        Product::updateOrCreate(
            ['slug' => 'vitamin-c-serum'],
            [
                'category_id' => $serums->id,
                'name' => 'Vitamin C Serum',
                'slug' => 'vitamin-c-serum',
                'description' => 'Brightens skin and helps reduce dark spots.',
                'price' => 19.99,
                'stock' => 25,
                'is_active' => true,
            ]
        );
    }
}

