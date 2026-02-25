<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\ProductChatbotService;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test products
        \App\Models\Product::factory()->create([
            'name' => 'Wireless Headphones',
            'category' => 'Electronics',
            'price' => 99.99,
            'description' => 'High-quality wireless headphones with noise cancellation',
            'features' => ['Bluetooth', 'Noise Cancellation', 'Long Battery Life']
        ]);
        
        \App\Models\Product::factory()->create([
            'name' => 'Smart Watch',
            'category' => 'Electronics',
            'price' => 199.99,
            'description' => 'Feature-rich smartwatch with health monitoring',
            'features' => ['Heart Rate Monitor', 'GPS', 'Water Resistant']
        ]);
        
        \App\Models\Product::factory()->create([
            'name' => 'Running Shoes',
            'category' => 'Sports',
            'price' => 79.99,
            'description' => 'Comfortable running shoes for athletes',
            'features' => ['Breathable', 'Lightweight', 'Durable']
        ]);
    }

    public function test_chatbot_index_page_loads()
    {
        $response = $this->get('/chatbot');
        
        $response->assertStatus(200);
        $response->assertSee('Product Assistant Chatbot');
        $response->assertSee('Ask me anything about our products!');
    }

    public function test_chatbot_responds_to_question()
    {
        $service = new ProductChatbotService();
        $response = $service->analyzeAndRespond('What electronics products do you have?', 'en');
        
        $this->assertIsString($response);
        $this->assertNotEmpty($response);
        $this->assertStringContainsString('products', $response);
    }

    public function test_chatbot_api_endpoint()
    {
        $response = $this->postJson('/chatbot/chat', [
            'message' => 'What electronics products do you have?',
            'language' => 'en'
        ]);
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'response',
            'timestamp'
        ]);
        
        $this->assertNotEmpty($response->json('response'));
    }

    public function test_chatbot_with_different_language()
    {
        $service = new ProductChatbotService();
        $response = $service->analyzeAndRespond('¿Qué productos de electrónica tienes?', 'es');
        
        $this->assertIsString($response);
        $this->assertNotEmpty($response);
    }

    public function test_chatbot_validation()
    {
        // Test missing message
        $response = $this->postJson('/chatbot/chat', [
            'language' => 'en'
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['message']);
        
        // Test invalid language
        $response = $this->postJson('/chatbot/chat', [
            'message' => 'Test message',
            'language' => 'invalid'
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['language']);
    }

    public function test_chatbot_handles_empty_database()
    {
        // Clear all products
        \App\Models\Product::query()->delete();
        
        $service = new ProductChatbotService();
        $response = $service->analyzeAndRespond('What products do you have?', 'en');
        
        $this->assertIsString($response);
        $this->assertNotEmpty($response);
    }
}
