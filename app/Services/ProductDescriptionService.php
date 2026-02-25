<?php

namespace App\Services;

use Exception;
use App\Ai\Agents\DescriptionGenerator;
use Illuminate\Support\Facades\Log;
use OpenAI;

class ProductDescriptionService
{
    public function generateDescription(array $productData, string $language = 'en'): string
    {
//        try {
            $prompt = $this->buildPrompt($productData, $language);
            $agent = DescriptionGenerator::make();
            $client = OpenAI::factory()
                ->withApiKey(config('openai.api_key'))
                ->withBaseUri('https://api.avalai.ir/v1')
                ->make();
            $response = $client->chat()->create([
                'model' => 'gpt-5-nano', // می‌توانید از هر مدل پشتیبانی شده استفاده کنید
                'messages' => [
                    ['role' => 'system', 'content' => $agent->instructions()],
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

            return $response->choices[0]->message->content ?? $this->generateFallbackDescription($productData, $language);
//        } catch (Exception $e) {
//            Log::error('AI Description Generation Error: ' . $e->getMessage());
//            return $this->generateFallbackDescription($productData, $language);
//        }
    }

    private function buildPrompt(array $productData, string $language = 'en'): string
    {
        $name = $productData['name'] ?? 'Unknown Product';
        $category = $productData['category'] ?? 'General';
        $features = $productData['features'] ?? [];
        $price = $productData['price'] ?? 0;

        $featuresText = is_array($features) ? implode(', ', $features) : $features;

        $languagePrompts = [
            'en' => "Generate a compelling and professional product description for:",
            'es' => "Genera una descripción de producto convincente y profesional para:",
            'fr' => "Générez une description de produit convaincante et professionnelle pour:",
            'de' => "Erstellen Sie eine überzeugende und professionelle Produktbeschreibung für:",
            'fa' => "توضیحات محصول متقاعدکننده و حرفه‌ای برای محصول زیر ایجاد کنید:",
        ];

        $prompt = ($languagePrompts[$language] ?? $languagePrompts['en']) . "

Product Name: {$name}
Category: {$category}
Price: $" . number_format($price, 2) . "
Key Features: {$featuresText}

Create a persuasive description that highlights benefits and features, keeps it between 100-200 words, and includes a call to action.";

        return $prompt;
    }

    private function generateFallbackDescription(array $productData, string $language = 'en'): string
    {
        $name = $productData['name'] ?? 'Unknown Product';
        $category = $productData['category'] ?? 'General';
        $features = $productData['features'] ?? [];

        $featuresText = is_array($features) ? implode(', ', $features) : $features;

        $fallbackTemplates = [
            'en' => "Discover the {$name}, a premium {$category} product designed to meet your needs. "
                . "This exceptional item offers quality and value that you won't find elsewhere. "
                . ($featuresText ? "Key features include: {$featuresText}. " : "")
                . "Perfect for those who demand the best. Order yours today and experience the difference!",

            'es' => "Descubre {$name}, un producto premium de {$category} diseñado para satisfacer tus necesidades. "
                . "Este artículo excepcional ofrece calidad y valor que no encontrarás en ningún otro lugar. "
                . ($featuresText ? "Características clave incluyen: {$featuresText}. " : "")
                . "Perfecto para quienes exigen lo mejor. ¡Pide el tuyo hoy y experimenta la diferencia!",

            'fr' => "Découvrez {$name}, un produit premium de {$category} conçu pour répondre à vos besoins. "
                . "Cet article exceptionnel offre une qualité et une valeur que vous ne trouverez nulle part ailleurs. "
                . ($featuresText ? "Les caractéristiques clés incluent : {$featuresText}. " : "")
                . "Parfait pour ceux qui exigent le meilleur. Commandez le vôtre aujourd'hui et découvrez la différence!",

            'de' => "Entdecken Sie {$name}, ein Premium-{$category}-Produkt, das entwickelt wurde, um Ihre Bedürfnisse zu erfüllen. "
                . "Dieser außergewöhnliche Artikel bietet Qualität und Wert, den Sie nirgendwo anders finden werden. "
                . ($featuresText ? "Hauptmerkmale umfassen: {$featuresText}. " : "")
                . "Perfekt für diejenigen, die das Beste verlangen. Bestellen Sie noch heute und erleben Sie den Unterschied!",

            'fa' => "{$name} را کشف کنید، یک محصول {$category} پریمیوم که برای برآورده کردن نیازهای شما طراحی شده است. "
                . "این کاری استثنایی کیفیت و ارزشی را ارائه می‌دهد که در جای دیگر پیدا نخواهید کرد. "
                . ($featuresText ? "ویژگی‌های کلیدی شامل: {$featuresText} است. " : "")
                . "عالی برای کسانی که بهترین را می‌خواهند. امروز سفارش دهید و تفاوت را تجربه کنید!",
        ];

        return $fallbackTemplates[$language] ?? $fallbackTemplates['en'];
    }
}
