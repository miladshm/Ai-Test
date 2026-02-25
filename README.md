# AI Product Description Generator

A Laravel application that leverages artificial intelligence to generate compelling product descriptions in multiple languages. This project demonstrates the integration of AI services with a modern web framework to create intelligent e-commerce solutions.

## Features

- **AI-Powered Description Generation**: Automatically generate professional product descriptions using advanced AI models
- **Multi-Language Support**: Generate descriptions in English, Spanish, French, German, and Persian (Farsi)
- **Fallback System**: Reliable fallback descriptions when AI services are unavailable
- **Product Management**: Full CRUD operations for products with AI integration
- **RESTful API**: JSON endpoints for AI description generation
- **Modern UI**: Clean, responsive interface built with Laravel and modern frontend tools

## Tech Stack

- **Backend**: Laravel 12.0 (PHP 8.4+)
- **AI Integration**: Laravel AI Package with multiple providers
- **Database**: SQLite (configurable)
- **Frontend**: Vite with modern CSS/JS
- **AI Providers**: 
  - Avalai (primary)
  - OpenAI, Gemini, Anthropic, and more

## Installation

### Prerequisites

- PHP 8.4 or higher
- Composer
- Node.js and NPM
- SQLite or other supported database

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/miladshm/Ai-Test
   cd ai-product-description-generator
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure AI provider**
   
   Edit your `.env` file and add your AI API key:
   ```env
   AVALAI_API_KEY=your_avalai_api_key_here
   AVALAI_API_URL=https://api.avalai.ir/v1
   ```

   Optional: Configure other AI providers:
   ```env
   OPENAI_API_KEY=your_openai_key
   GEMINI_API_KEY=your_gemini_key
   ANTHROPIC_API_KEY=your_anthropic_key
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

   For a complete development environment with hot reload:
   ```bash
   composer run dev
   ```

## Usage

### Web Interface

1. Navigate to `http://localhost:8000`
2. Create a new product using the "Add Product" button
3. Fill in product details (name, price, category, features)
4. Toggle "Generate AI Description" and select your preferred language
5. Save the product to see the AI-generated description

### API Usage

Generate product descriptions via API:

```bash
curl -X POST http://localhost:8000/api/products/generate-description \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Wireless Headphones",
    "price": 99.99,
    "category": "Electronics",
    "features": ["Bluetooth 5.0", "Noise Cancellation", "30hr Battery"],
    "language": "en"
  }'
```

### Supported Languages

- `en` - English
- `es` - Spanish  
- `fr` - French
- `de` - German
- `fa` - Persian (Farsi)

## Configuration

### AI Provider Configuration

The application supports multiple AI providers. Configure them in `config/ai.php`:

```php
'providers' => [
    'avalai' => [
        'driver' => \App\Ai\Providers\AvalaiProvider::class,
        'key' => env('AVALAI_API_KEY'),
        'url' => env('AVALAI_BASE_URL', 'https://api.avalai.ir/v1')
    ],
    // ... other providers
]
```

### Custom AI Prompts

Modify the description generation logic in `app/Services/ProductDescriptionService.php` to customize prompts and behavior.

## Project Structure

```
app/
├── Ai/
│   ├── Agents/DescriptionGenerator.php    # AI agent for description generation
│   ├── Providers/AvalaiProvider.php       # Custom AI provider
│   └── Gateways/AvalAiTextGateway.php     # API gateway
├── Http/Controllers/
│   └── ProductController.php              # Product management and AI integration
├── Models/
│   └── Product.php                        # Product model with AI fields
└── Services/
    └── ProductDescriptionService.php      # Core AI description logic
```

## Testing

Run the test suite:

```bash
composer run test
# or
php artisan test
```

## Development Scripts

The project includes helpful Composer scripts:

- `composer run setup` - Full project setup from scratch
- `composer run dev` - Start development environment with hot reload
- `composer run test` - Run test suite

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Security

If you discover any security-related issues, please email security@example.com instead of using the issue tracker.

## Support

For questions and support:

- Create an issue in the GitHub repository
- Check the [Laravel documentation](https://laravel.com/docs)
- Review the [AI package documentation](https://laravel.com/docs/ai)

---

**Built with ❤️ using Laravel and AI**
