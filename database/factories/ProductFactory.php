<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 10, 50000),
            'category_id' => Category::factory(),
            'in_stock' => $this->faker->boolean(80),
            'rating' => $this->faker->randomFloat(1, 1, 5),
        ];
    }

    public function inStock(): static
    {
        return $this->state(['in_stock' => true]);
    }

    public function outOfStock(): static
    {
        return $this->state(['in_stock' => false]);
    }

    public function withRating(float $rating): static
    {
        return $this->state(['rating' => $rating]);
    }
}
