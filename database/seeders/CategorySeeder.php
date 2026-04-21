<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Электроника', 'Одежда', 'Дом и сад',
            'Спорт и отдых', 'Книги и медиа',
        ];

        foreach ($categories as $name) {
            Category::factory()->create(['name' => $name]);
        }
    }
}
