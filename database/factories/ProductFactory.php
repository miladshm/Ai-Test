<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports', 'Toys', 'Food', 'Beauty'];
        $features = [
            ['Warranty', 'Water Resistant', 'Bluetooth'],
            ['Eco-Friendly', 'Organic', 'Recyclable'],
            ['Best Seller', 'Award Winning', 'Limited Edition'],
            ['Fast Shipping', 'Free Returns', '24/7 Support'],
            ['Premium Quality', 'Handmade', 'Made in USA']
        ];
        
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(10),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'category' => $this->faker->randomElement($categories),
            'features' => $this->faker->randomElement($features),
            'ai_generated_description' => null,
        ];
    }
}
