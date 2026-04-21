<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductIndexTest extends TestCase
{
    use RefreshDatabase;

    private Category $electronicsCategory;

    private Category $clothingCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->electronicsCategory = Category::create(['name' => 'Electronics']);
        $this->clothingCategory = Category::create(['name' => 'Clothing']);
    }

    private function createProduct(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Test Product',
            'price' => 99.99,
            'category_id' => $this->electronicsCategory->id,
            'in_stock' => true,
            'rating' => 4.0,
        ], $attributes));
    }

    public function test_basic_listing_returns_200_with_pagination_structure(): void
    {
        $this->createProduct(['name' => 'Product A']);
        $this->createProduct(['name' => 'Product B']);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'data' => [
                'pagination' => [
                    'page',
                    'per_page',
                    'total',
                    'last_page',
                ],
                'items',
            ],
        ]);
        $response->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_q_name_search(): void
    {
        $this->createProduct(['name' => 'iPhone 15 Pro']);
        $this->createProduct(['name' => 'Samsung Galaxy']);
        $this->createProduct(['name' => 'Sony Headphones']);

        $response = $this->getJson('/api/v1/products?filter[q]=iPhone');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'iPhone 15 Pro');
    }

    public function test_filter_by_price_from(): void
    {
        $this->createProduct(['name' => 'Cheap Product', 'price' => 10.00]);
        $this->createProduct(['name' => 'Mid Product', 'price' => 50.00]);
        $this->createProduct(['name' => 'Expensive Product', 'price' => 200.00]);

        $response = $this->getJson('/api/v1/products?filter[price_from]=50');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_price_to(): void
    {
        $this->createProduct(['name' => 'Cheap Product', 'price' => 10.00]);
        $this->createProduct(['name' => 'Mid Product', 'price' => 50.00]);
        $this->createProduct(['name' => 'Expensive Product', 'price' => 200.00]);

        $response = $this->getJson('/api/v1/products?filter[price_to]=50');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_price_range(): void
    {
        $this->createProduct(['name' => 'Cheap Product', 'price' => 10.00]);
        $this->createProduct(['name' => 'Mid Product', 'price' => 50.00]);
        $this->createProduct(['name' => 'Expensive Product', 'price' => 200.00]);

        $response = $this->getJson('/api/v1/products?filter[price_from]=20&filter[price_to]=100');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'Mid Product');
    }

    public function test_filter_by_category_id(): void
    {
        $this->createProduct(['name' => 'Electronics Product', 'category_id' => $this->electronicsCategory->id]);
        $this->createProduct(['name' => 'Clothing Product', 'category_id' => $this->clothingCategory->id]);
        $this->createProduct(['name' => 'Another Electronics', 'category_id' => $this->electronicsCategory->id]);

        $response = $this->getJson('/api/v1/products?filter[category_id]='.$this->clothingCategory->id);

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'Clothing Product');
    }

    public function test_filter_by_in_stock_true(): void
    {
        $this->createProduct(['name' => 'In Stock Product', 'in_stock' => true]);
        $this->createProduct(['name' => 'Out of Stock Product', 'in_stock' => false]);
        $this->createProduct(['name' => 'Also In Stock', 'in_stock' => true]);

        $response = $this->getJson('/api/v1/products?filter[in_stock]=true');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_in_stock_false(): void
    {
        $this->createProduct(['name' => 'In Stock Product', 'in_stock' => true]);
        $this->createProduct(['name' => 'Out of Stock Product', 'in_stock' => false]);

        $response = $this->getJson('/api/v1/products?filter[in_stock]=false');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'Out of Stock Product');
    }

    public function test_filter_by_rating_from(): void
    {
        $this->createProduct(['name' => 'Low Rating', 'rating' => 2.5]);
        $this->createProduct(['name' => 'Mid Rating', 'rating' => 3.5]);
        $this->createProduct(['name' => 'High Rating', 'rating' => 4.8]);

        $response = $this->getJson('/api/v1/products?filter[rating_from]=4.0');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'High Rating');
    }

    public function test_sort_price_asc(): void
    {
        $this->createProduct(['name' => 'Most Expensive', 'price' => 500.00]);
        $this->createProduct(['name' => 'Cheapest', 'price' => 10.00]);
        $this->createProduct(['name' => 'Middle Price', 'price' => 100.00]);

        $response = $this->getJson('/api/v1/products?sort=price_asc');

        $response->assertStatus(200);
        $items = $response->json('data.items');
        $this->assertEquals('Cheapest', $items[0]['name']);
        $this->assertEquals('Middle Price', $items[1]['name']);
        $this->assertEquals('Most Expensive', $items[2]['name']);
    }

    public function test_sort_price_desc(): void
    {
        $this->createProduct(['name' => 'Most Expensive', 'price' => 500.00]);
        $this->createProduct(['name' => 'Cheapest', 'price' => 10.00]);
        $this->createProduct(['name' => 'Middle Price', 'price' => 100.00]);

        $response = $this->getJson('/api/v1/products?sort=price_desc');

        $response->assertStatus(200);
        $items = $response->json('data.items');
        $this->assertEquals('Most Expensive', $items[0]['name']);
        $this->assertEquals('Middle Price', $items[1]['name']);
        $this->assertEquals('Cheapest', $items[2]['name']);
    }

    public function test_sort_rating_desc(): void
    {
        $this->createProduct(['name' => 'Low Rating', 'rating' => 2.0]);
        $this->createProduct(['name' => 'High Rating', 'rating' => 4.9]);
        $this->createProduct(['name' => 'Mid Rating', 'rating' => 3.5]);

        $response = $this->getJson('/api/v1/products?sort=rating_desc');

        $response->assertStatus(200);
        $items = $response->json('data.items');
        $this->assertEquals('High Rating', $items[0]['name']);
        $this->assertEquals('Mid Rating', $items[1]['name']);
        $this->assertEquals('Low Rating', $items[2]['name']);
    }

    public function test_sort_newest(): void
    {
        $oldest = $this->createProduct(['name' => 'Oldest Product']);
        DB::table('products')
            ->where('id', $oldest->id)
            ->update(['created_at' => now()->subDays(10)]);

        $newest = $this->createProduct(['name' => 'Newest Product']);
        DB::table('products')
            ->where('id', $newest->id)
            ->update(['created_at' => now()]);

        $middle = $this->createProduct(['name' => 'Middle Product']);
        DB::table('products')
            ->where('id', $middle->id)
            ->update(['created_at' => now()->subDays(5)]);

        $response = $this->getJson('/api/v1/products?sort=newest');

        $response->assertStatus(200);
        $items = $response->json('data.items');
        $this->assertEquals('Newest Product', $items[0]['name']);
        $this->assertEquals('Middle Product', $items[1]['name']);
        $this->assertEquals('Oldest Product', $items[2]['name']);
    }

    public function test_pagination_page_param(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $this->createProduct(['name' => "Product $i", 'price' => $i * 10]);
        }

        $response = $this->getJson('/api/v1/products?page=2&per_page=5&sort=price_asc');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.page', 2);
        $response->assertJsonPath('data.pagination.per_page', 5);
        $response->assertJsonPath('data.pagination.total', 20);
        $items = $response->json('data.items');
        $this->assertCount(5, $items);
        // page 2 with per_page=5 and sort price_asc => products 6-10 (prices 60-100)
        $this->assertEquals('Product 6', $items[0]['name']);
    }

    public function test_pagination_per_page_param(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->createProduct(['name' => "Product $i"]);
        }

        $response = $this->getJson('/api/v1/products?per_page=3');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.per_page', 3);
        $response->assertJsonPath('data.pagination.total', 10);
        $response->assertJsonPath('data.pagination.last_page', 4);
        $items = $response->json('data.items');
        $this->assertCount(3, $items);
    }

    public function test_response_includes_category_name(): void
    {
        $this->createProduct(['name' => 'Electronics Item', 'category_id' => $this->electronicsCategory->id]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200);
        $response->assertJsonPath('data.items.0.category_name', 'Electronics');
    }

    public function test_invalid_sort_returns_422(): void
    {
        $response = $this->getJson('/api/v1/products?sort=invalid_sort_value');

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Validation failed');
    }

    public function test_price_from_greater_than_price_to_returns_422(): void
    {
        $response = $this->getJson('/api/v1/products?price_from=1000&price_to=500');

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Validation failed');
        $response->assertJsonStructure(['errors' => ['price_to']]);
    }

    public function test_rating_from_exceeds_maximum_returns_422(): void
    {
        $response = $this->getJson('/api/v1/products?rating_from=6');

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Validation failed');
        $response->assertJsonStructure(['errors' => ['rating_from']]);
    }

    public function test_per_page_exceeds_maximum_returns_422(): void
    {
        $response = $this->getJson('/api/v1/products?per_page=501');

        $response->assertStatus(422);
        $response->assertJsonPath('message', 'Validation failed');
        $response->assertJsonStructure(['errors' => ['per_page']]);
    }

    public function test_nonexistent_category_returns_empty_list(): void
    {
        $this->createProduct(['name' => 'Product A']);

        $response = $this->getJson('/api/v1/products?filter[category_id]=99999');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 0);
        $response->assertJsonPath('data.items', []);
    }

    public function test_cache_invalidated_after_product_update(): void
    {
        $product = $this->createProduct(['name' => 'Original Name']);

        $this->getJson('/api/v1/products');

        $product->update(['name' => 'Updated Name']);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200);
        $response->assertJsonPath('data.items.0.name', 'Updated Name');
    }
}
