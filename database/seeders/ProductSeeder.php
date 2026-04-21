<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        // По 10 товаров на каждую категорию
        $categories->each(function (Category $category) {
            // 8 в наличии
            Product::factory(8)->inStock()->create(['category_id' => $category->id]);
            // 2 не в наличии
            Product::factory(2)->outOfStock()->create(['category_id' => $category->id]);
        });
    }
}
