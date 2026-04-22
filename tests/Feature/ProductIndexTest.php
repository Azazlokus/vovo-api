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

    private Category $electronics;

    private Category $clothing;

    protected function setUp(): void
    {
        parent::setUp();

        $this->electronics = Category::factory()->create(['name' => 'Electronics']);
        $this->clothing = Category::factory()->create(['name' => 'Clothing']);
    }

    public function test_basic_listing_returns_200_with_pagination_structure(): void
    {
        Product::factory(2)->create(['category_id' => $this->electronics->id]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'data' => [
                'pagination' => ['page', 'per_page', 'total', 'last_page'],
                'items',
            ],
        ]);
        $response->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_q_name_search(): void
    {
        Product::factory()->create(['name' => 'iPhone 15 Pro', 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Samsung Galaxy', 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Sony Headphones', 'category_id' => $this->electronics->id]);

        $response = $this->getJson('/api/v1/products?filter[q]=iPhone');

        $response->assertStatus(200);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'iPhone 15 Pro');
    }

    public function test_filter_by_price_from(): void
    {
        Product::factory()->create(['name' => 'Cheap', 'price' => 10, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Mid', 'price' => 50, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Expensive', 'price' => 200, 'category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[price_from]=50')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_price_to(): void
    {
        Product::factory()->create(['name' => 'Cheap', 'price' => 10, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Mid', 'price' => 50, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Expensive', 'price' => 200, 'category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[price_to]=50')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_price_range(): void
    {
        Product::factory()->create(['name' => 'Cheap', 'price' => 10, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Mid', 'price' => 50, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Expensive', 'price' => 200, 'category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[price_from]=20&filter[price_to]=100')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.name', 'Mid');
    }

    public function test_filter_by_category_id(): void
    {
        Product::factory(2)->create(['category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Dress', 'category_id' => $this->clothing->id]);

        $this->getJson('/api/v1/products?filter[category_id]='.$this->clothing->id)
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.name', 'Dress');
    }

    public function test_filter_by_in_stock_true(): void
    {
        Product::factory(2)->inStock()->create(['category_id' => $this->electronics->id]);
        Product::factory()->outOfStock()->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[in_stock]=true')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 2);
    }

    public function test_filter_by_in_stock_false(): void
    {
        Product::factory()->inStock()->create(['category_id' => $this->electronics->id]);
        Product::factory()->outOfStock()->create(['name' => 'Out', 'category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[in_stock]=false')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.name', 'Out');
    }

    public function test_filter_by_rating_from(): void
    {
        Product::factory()->withRating(2.5)->create(['category_id' => $this->electronics->id]);
        Product::factory()->withRating(3.5)->create(['category_id' => $this->electronics->id]);
        Product::factory()->withRating(4.8)->create(['name' => 'Top Rated', 'category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[rating_from]=4.0')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.name', 'Top Rated');
    }

    public function test_sort_price_asc(): void
    {
        Product::factory()->create(['name' => 'Expensive', 'price' => 500, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Cheap', 'price' => 10, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Mid', 'price' => 100, 'category_id' => $this->electronics->id]);

        $items = $this->getJson('/api/v1/products?sort=price_asc')
            ->assertStatus(200)
            ->json('data.items');

        $this->assertEquals(['Cheap', 'Mid', 'Expensive'], array_column($items, 'name'));
    }

    public function test_sort_price_desc(): void
    {
        Product::factory()->create(['name' => 'Expensive', 'price' => 500, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Cheap', 'price' => 10, 'category_id' => $this->electronics->id]);
        Product::factory()->create(['name' => 'Mid', 'price' => 100, 'category_id' => $this->electronics->id]);

        $items = $this->getJson('/api/v1/products?sort=price_desc')
            ->assertStatus(200)
            ->json('data.items');

        $this->assertEquals(['Expensive', 'Mid', 'Cheap'], array_column($items, 'name'));
    }

    public function test_sort_rating_desc(): void
    {
        Product::factory()->withRating(2.0)->create(['name' => 'Low', 'category_id' => $this->electronics->id]);
        Product::factory()->withRating(4.9)->create(['name' => 'High', 'category_id' => $this->electronics->id]);
        Product::factory()->withRating(3.5)->create(['name' => 'Mid', 'category_id' => $this->electronics->id]);

        $items = $this->getJson('/api/v1/products?sort=rating_desc')
            ->assertStatus(200)
            ->json('data.items');

        $this->assertEquals(['High', 'Mid', 'Low'], array_column($items, 'name'));
    }

    public function test_sort_newest(): void
    {
        $oldest = Product::factory()->create(['name' => 'Oldest', 'category_id' => $this->electronics->id]);
        DB::table('products')->where('id', $oldest->id)->update(['created_at' => now()->subDays(10)]);

        $newest = Product::factory()->create(['name' => 'Newest', 'category_id' => $this->electronics->id]);
        DB::table('products')->where('id', $newest->id)->update(['created_at' => now()]);

        $middle = Product::factory()->create(['name' => 'Middle', 'category_id' => $this->electronics->id]);
        DB::table('products')->where('id', $middle->id)->update(['created_at' => now()->subDays(5)]);

        $items = $this->getJson('/api/v1/products?sort=newest')
            ->assertStatus(200)
            ->json('data.items');

        $this->assertEquals(['Newest', 'Middle', 'Oldest'], array_column($items, 'name'));
    }

    public function test_pagination_page_param(): void
    {
        Product::factory(20)->sequence(fn ($s) => [
            'name' => 'Product '.($s->index + 1),
            'price' => ($s->index + 1) * 10,
        ])->create(['category_id' => $this->electronics->id]);

        $response = $this->getJson('/api/v1/products?page=2&per_page=5&sort=price_asc');

        $response->assertStatus(200)
            ->assertJsonPath('data.pagination.page', 2)
            ->assertJsonPath('data.pagination.per_page', 5)
            ->assertJsonPath('data.pagination.total', 20);

        $this->assertCount(5, $response->json('data.items'));
        $this->assertEquals('Product 6', $response->json('data.items.0.name'));
    }

    public function test_pagination_per_page_param(): void
    {
        Product::factory(10)->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?per_page=3')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.per_page', 3)
            ->assertJsonPath('data.pagination.total', 10)
            ->assertJsonPath('data.pagination.last_page', 4);
    }

    public function test_response_includes_category_name(): void
    {
        Product::factory()->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products')
            ->assertStatus(200)
            ->assertJsonPath('data.items.0.category_name', 'Electronics');
    }

    // ─── Негативные сценарии ──────────────────────────────────────────────────

    public function test_invalid_sort_returns_422(): void
    {
        $this->getJson('/api/v1/products?sort=invalid')
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed');
    }

    public function test_price_from_greater_than_price_to_returns_422(): void
    {
        $this->getJson('/api/v1/products?filter[price_from]=1000&filter[price_to]=500')
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['filter.price_to']]);
    }

    public function test_rating_from_exceeds_maximum_returns_422(): void
    {
        $this->getJson('/api/v1/products?filter[rating_from]=6')
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['filter.rating_from']]);
    }

    public function test_per_page_exceeds_maximum_returns_422(): void
    {
        $this->getJson('/api/v1/products?per_page=501')
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['per_page']]);
    }

    public function test_nonexistent_category_returns_empty_list(): void
    {
        Product::factory()->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products?filter[category_id]=99999')
            ->assertStatus(200)
            ->assertJsonPath('data.pagination.total', 0)
            ->assertJsonPath('data.items', []);
    }

    public function test_cache_invalidated_after_product_update(): void
    {
        $product = Product::factory()->create([
            'name' => 'Original Name',
            'category_id' => $this->electronics->id,
        ]);

        $this->getJson('/api/v1/products');

        $product->update(['name' => 'Updated Name']);

        $this->getJson('/api/v1/products')
            ->assertStatus(200)
            ->assertJsonPath('data.items.0.name', 'Updated Name');
    }

    // ─── X-Cache заголовок ─────────────────────────────────────────────────────

    public function test_first_request_returns_x_cache_miss(): void
    {
        Product::factory()->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products')
            ->assertStatus(200)
            ->assertHeader('X-Cache', 'MISS');
    }

    public function test_second_request_returns_x_cache_hit(): void
    {
        Product::factory()->create(['category_id' => $this->electronics->id]);

        $this->getJson('/api/v1/products');

        $this->getJson('/api/v1/products')
            ->assertStatus(200)
            ->assertHeader('X-Cache', 'HIT');
    }
}
