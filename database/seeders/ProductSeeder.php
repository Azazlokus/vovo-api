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
        $categories = Category::all()->keyBy('name');

        $products = [
            // Electronics (category 1)
            ['name' => 'Apple iPhone 15 Pro', 'price' => 999.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Samsung Galaxy S24', 'price' => 849.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Sony WH-1000XM5 Headphones', 'price' => 349.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.9],
            ['name' => 'Dell XPS 15 Laptop', 'price' => 1499.99, 'category' => 'Electronics', 'in_stock' => false, 'rating' => 4.5],
            ['name' => 'Apple iPad Pro 12.9"', 'price' => 1099.00, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'LG OLED 55" TV', 'price' => 1299.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Logitech MX Master 3 Mouse', 'price' => 99.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Bose SoundLink Mini Speaker', 'price' => 149.99, 'category' => 'Electronics', 'in_stock' => false, 'rating' => 4.4],
            ['name' => 'Kindle Paperwhite', 'price' => 139.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'GoPro Hero 12', 'price' => 399.99, 'category' => 'Electronics', 'in_stock' => true, 'rating' => 4.5],

            // Clothing (category 2)
            ['name' => "Levi's 501 Original Jeans", 'price' => 69.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.3],
            ['name' => 'Nike Air Max 270 Sneakers', 'price' => 129.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.5],
            ['name' => 'Adidas Ultraboost 23', 'price' => 189.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'The North Face Puffer Jacket', 'price' => 249.99, 'category' => 'Clothing', 'in_stock' => false, 'rating' => 4.7],
            ['name' => 'Ralph Lauren Polo Shirt', 'price' => 89.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.2],
            ['name' => 'Patagonia Fleece Pullover', 'price' => 139.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Calvin Klein Dress', 'price' => 79.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.1],
            ['name' => 'Under Armour Sports Bra', 'price' => 39.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.4],
            ['name' => 'Zara Wool Coat', 'price' => 199.99, 'category' => 'Clothing', 'in_stock' => false, 'rating' => 4.0],
            ['name' => 'Columbia Hiking Pants', 'price' => 64.99, 'category' => 'Clothing', 'in_stock' => true, 'rating' => 4.3],

            // Home & Garden (category 3)
            ['name' => 'Dyson V15 Detect Vacuum', 'price' => 699.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'Instant Pot Duo 7-in-1', 'price' => 99.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Philips Hue Starter Kit', 'price' => 199.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.5],
            ['name' => 'Weber Spirit II Gas Grill', 'price' => 549.99, 'category' => 'Home & Garden', 'in_stock' => false, 'rating' => 4.6],
            ['name' => 'KitchenAid Stand Mixer', 'price' => 449.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.9],
            ['name' => 'Roomba i7+ Robot Vacuum', 'price' => 799.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.4],
            ['name' => 'Calphalon 10-piece Cookware Set', 'price' => 299.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Nest Learning Thermostat', 'price' => 249.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.5],
            ['name' => 'Fiskars Garden Tool Set', 'price' => 49.99, 'category' => 'Home & Garden', 'in_stock' => true, 'rating' => 4.3],
            ['name' => 'Ring Video Doorbell Pro', 'price' => 179.99, 'category' => 'Home & Garden', 'in_stock' => false, 'rating' => 4.2],

            // Sports & Outdoors (category 4)
            ['name' => 'Peloton Bike+', 'price' => 2495.00, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Yeti Tundra 45 Cooler', 'price' => 299.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Hydro Flask 32oz Water Bottle', 'price' => 44.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'Trek Marlin 5 Mountain Bike', 'price' => 679.99, 'category' => 'Sports & Outdoors', 'in_stock' => false, 'rating' => 4.5],
            ['name' => 'Garmin Forerunner 945 GPS Watch', 'price' => 499.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'TRX Home2 Suspension Trainer', 'price' => 189.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.4],
            ['name' => 'Osprey Atmos 65 Backpack', 'price' => 289.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.9],
            ['name' => 'Callaway Strata Golf Set', 'price' => 349.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.3],
            ['name' => 'Wilson Pro Staff Tennis Racket', 'price' => 199.99, 'category' => 'Sports & Outdoors', 'in_stock' => false, 'rating' => 4.6],
            ['name' => 'Fitbit Charge 6 Fitness Tracker', 'price' => 159.99, 'category' => 'Sports & Outdoors', 'in_stock' => true, 'rating' => 4.2],

            // Books & Media (category 5)
            ['name' => 'Atomic Habits by James Clear', 'price' => 16.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.9],
            ['name' => 'The Pragmatic Programmer', 'price' => 49.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'Clean Code by Robert Martin', 'price' => 44.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'Design Patterns: GoF', 'price' => 54.99, 'category' => 'Books & Media', 'in_stock' => false, 'rating' => 4.6],
            ['name' => 'The Linux Command Line', 'price' => 39.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.7],
            ['name' => 'JavaScript: The Good Parts', 'price' => 29.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.4],
            ['name' => 'Deep Work by Cal Newport', 'price' => 14.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.8],
            ['name' => 'The Lean Startup', 'price' => 17.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.5],
            ['name' => 'Zero to One by Peter Thiel', 'price' => 15.99, 'category' => 'Books & Media', 'in_stock' => true, 'rating' => 4.6],
            ['name' => 'Thinking, Fast and Slow', 'price' => 18.99, 'category' => 'Books & Media', 'in_stock' => false, 'rating' => 4.7],
        ];

        foreach ($products as $productData) {
            $categoryName = $productData['category'];
            unset($productData['category']);
            $productData['category_id'] = $categories[$categoryName]->id;
            Product::create($productData);
        }
    }
}
