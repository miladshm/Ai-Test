<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\ProductDescriptionService;

class ProductDescriptionTest extends TestCase
{
    public function test_ai_description_generation()
    {
        $service = new ProductDescriptionService();
        
        $productData = [
            'name' => 'Premium Wireless Headphones',
            'price' => 299.99,
            'category' => 'Electronics',
            'features' => [
                'Active Noise Cancellation',
                '30-hour battery life',
                'Bluetooth 5.0',
                'Premium leather cushions'
            ]
        ];

        $description = $service->generateDescription($productData);

        $this->assertIsString($description);
        $this->assertNotEmpty($description);
        $this->assertStringContainsStringIgnoringCase('headphones', $description);
    }

    public function test_fallback_description_generation()
    {
        $service = new ProductDescriptionService();
        
        $productData = [
            'name' => 'Test Product',
            'price' => 99.99,
            'category' => 'General',
            'features' => []
        ];

        $description = $service->generateDescription($productData);

        $this->assertIsString($description);
        $this->assertNotEmpty($description);
        $this->assertStringContainsStringIgnoringCase('Test Product', $description);
    }
}
