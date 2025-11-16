<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $productNames = [
            // Fruits
            'Apple', 'Orange', 'Banana', 'Grapes', 'Mango', 'Pineapple', 'Watermelon', 'Strawberry',

            // Vegetables
            'Carrot', 'Broccoli', 'Potato', 'Tomato', 'Cabbage', 'Lettuce', 'Cucumber',

            // Drinks
            'Coca-Cola', 'Sprite', 'Royal', 'Iced Tea', 'Mineral Water', 'Orange Juice',

            // Snacks
            'Oreo Cookies', 'Piattos Cheese', 'Nova Chips', 'Chippy Garlic', 'Ding Dong Mix',

            // Household Items
            'Laundry Detergent', 'Dishwashing Liquid', 'Fabric Conditioner', 'Toilet Tissue',

            // Beauty / Care
            'Shampoo', 'Conditioner', 'Body Wash', 'Lotion', 'Soap Bar',

            // Misc
            'Instant Coffee', 'Hotdog Pack', 'Cheese Slices', 'Bread Loaf',
        ];

        $name = $this->faker->randomElement($productNames);

        $stock = $this->faker->numberBetween(0, 50);

        return [
            'name' => $name,
            'price' => $this->faker->randomFloat(2, 10, 500),
            'description' => $this->faker->sentence(),

            'stock' => $stock,
            'low_stock_threshold' => $this->faker->numberBetween(3, 15),

            // Auto-generate a random image
            // You can change "200" to any size
            'image_path' => 'https://picsum.photos/seed/'.md5($name.rand()).'/200',
        ];
    }
}
