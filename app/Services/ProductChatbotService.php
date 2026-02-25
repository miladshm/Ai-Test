<?php

namespace App\Services;

use App\Models\Product;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class ProductChatbotService
{
    public function analyzeAndRespond(string $question, string $language = 'en'): string
    {
        try {
            $products = $this->getRelevantProducts($question);
            $context = $this->buildContext($products, $question);
            return $this->generateAIResponse($question, $context, $language);
        } catch (Exception $e) {
            Log::error('Chatbot service error: ' . $e->getMessage());
            return $this->getFallbackResponse($question, $language);
        }
    }

    private function getRelevantProducts(string $question): Collection
    {
        $query = Product::query();

        // normalize, unique and sort keywords (longer first to prefer specific matches)
        $keywords = array_values(array_unique($this->extractKeywords($question)));
        if (empty($keywords)) {
            return $query->orderByDesc('updated_at')->limit(10)->get();
        }

        $keywords = array_map(function ($k) {
            $k = mb_strtolower($k, 'UTF-8');
            // normalize common Arabic/Persian character variants
            $k = str_replace(['ك', 'ي'], ['ک', 'ی'], $k);
            return $k;
        }, $keywords);

        usort($keywords, function ($a, $b) {
            return mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8');
        });

        // build weighted relevance expression with bindings
        $scoreParts = [];
        $bindings = [];
        foreach ($keywords as $kw) {
            $like = '%' . $kw . '%';

            // Postgres: use CASE to convert boolean matches to integers
            $scoreParts[] = "(CASE WHEN name ILIKE ? THEN 1 ELSE 0 END) * 3";
            $bindings[] = $like;

            $scoreParts[] = "(CASE WHEN description ILIKE ? THEN 1 ELSE 0 END) * 2";
            $bindings[] = $like;

            $scoreParts[] = "(CASE WHEN category ILIKE ? THEN 1 ELSE 0 END) * 1";
            $bindings[] = $like;

            // For Postgres JSON support, matching via text is portable: features::text ILIKE ?
            $scoreParts[] = "(CASE WHEN features::text ILIKE ? THEN 1 ELSE 0 END) * 2";
            $bindings[] = $like;
        }

        $scoreExpression = '(' . implode(' + ', $scoreParts) . ')';
        $scoreSql = $scoreExpression . ' as relevance_score';

        // select with computed relevance, filter out zero relevance, order by relevance
        $products = $query
            ->selectRaw($scoreSql, $bindings)
            ->addSelect('*')
            // Use WHERE instead of HAVING to avoid PostgreSQL requiring GROUP BY
            ->whereRaw($scoreExpression . ' > 0', $bindings)
            ->orderByDesc('relevance_score')
            ->orderBy('name')
            ->limit(20)
            ->get();

        // if no relevant matches found, fallback to recent products
        if ($products->isEmpty()) {
            return Product::orderByDesc('updated_at')->limit(10)->get();
        }

        return $products;
    }

    private function extractKeywords(string $question): array
    {
        $question = strtolower($question);

        $stopWords = [
            'the', 'is', 'at', 'which', 'on', 'and', 'a', 'an', 'as', 'are', 'was', 'were',
            'been', 'be', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would',
            'should', 'could', 'may', 'might', 'must', 'shall', 'can', 'what', 'when',
            'where', 'why', 'how', 'who', 'whom', 'whose', 'i', 'you', 'he', 'she', 'it',
            'we', 'they', 'me', 'him', 'her', 'us', 'them', 'my', 'your', 'his', 'its',
            'our', 'their', 'show', 'tell', 'give', 'find', 'search', 'look', 'product',
            'products', 'price', 'prices', 'cost', 'cheap', 'expensive', 'affordable',
            // persian stop words
            'و', 'در', 'به', 'از', 'كه', 'مي', 'اين', 'است', 'را', 'با', 'هاي', 'براي', 'آن',
            'يك', 'شود', 'شده', 'خود', 'ها',
            'كرد',
            'شد',
            'اي',
            'تا',
            'كند',
            'بر',
            'بود',
            'گفت',
            'نيز',
            'وي',
            'هم',
            'كنند',
            'دارد',
            'ما',
            'كرده',
            'يا',
            'اما',
            'بايد',
            'دو',
            'اند',
            'هر',
            'خواهد',
            'او',
            'مورد',
            'آنها',
            'باشد',
            'ديگر',
            'مردم',
            'نمي',
            'بين',
            'پيش',
            'پس',
            'اگر',
            'همه',
            'صورت',
            'يكي',
            'هستند',
            'بي',
            'من',
            'دهد',
            'هزار',
            'نيست',
            'استفاده',
            'داد',
            'داشته',
            'راه',
            'داشت',
            'چه',
            'همچنين',
            'كردند',
            'داده',
            'بوده',
            'دارند',
            'همين',
            'ميليون',
            'سوي',
            'شوند',
            'بيشتر',
            'بسيار',
            'روي',
            'گرفته',
            'هايي',
            'تواند',
            'اول',
            'نام',
            'هيچ',
            'چند',
            'جديد',
            'بيش',
            'شدن',
            'كردن',
            'كنيم',
            'نشان',
            'حتي',
            'اينكه',
            'ولی',
            'توسط',
            'چنين',
            'برخي',
            'نه',
            'ديروز',
            'دوم',
            'درباره',
            'بعد',
            'مختلف',
            'گيرد',
            'شما',
            'گفته',
            'آنان',
            'بار',
            'طور',
            'گرفت',
            'دهند',
            'گذاري',
            'بسياري',
            'طي',
            'بودند',
            'ميليارد',
            'بدون',
            'تمام',
            'كل',
            'تر',
            'براساس',
            'شدند',
            'ترين',
            'امروز',
            'باشند',
            'ندارد',
            'چون',
            'قابل',
            'گويد',
            'ديگري',
            'همان',
            'خواهند',
            'قبل',
            'آمده',
            'اكنون',
            'تحت',
            'طريق',
            'گيري',
            'جاي',
            'هنوز',
            'چرا',
            'البته',
            'كنيد',
            'سازي',
            'سوم',
            'كنم',
            'بلكه',
            'زير',
            'توانند',
            'ضمن',
            'فقط',
            'بودن',
            'حق',
            'آيد',
            'وقتي',
            'اش',
            'يابد',
            'نخستين',
            'مقابل',
            'خدمات',
            'امسال',
            'تاكنون',
            'مانند',
            'تازه',
            'آورد',
            'فكر',
            'آنچه',
            'نخست',
            'نشده',
            'شايد',
            'چهار',
            'جريان',
            'پنج',
            'ساخته',
            'زيرا',
            'نزديك',
            'برداري',
            'كسي',
            'ريزي',
            'رفت',
            'گردد',
            'مثل',
            'آمد',
            'ام',
            'بهترين',
            'دانست',
            'كمتر',
            'دادن',
            'تمامي',
            'جلوگيري',
            'بيشتري',
            'ايم',
            'ناشي',
            'چيزي',
            'آنكه',
            'بالا',
            'بنابراين',
            'ايشان',
            'بعضي',
            'دادند',
            'داشتند',
            'برخوردار',
            'نخواهد',
            'هنگام',
            'نبايد',
            'غير',
            'نبود',
            'ديده',
            'وگو',
            'داريم',
            'چگونه',
            'بندي',
            'خواست',
            'فوق',
            'ده',
            'نوعي',
            'هستيم',
            'ديگران',
            'همچنان',
            'سراسر',
            'ندارند',
            'گروهي',
            'سعي',
            'روزهاي',
            'آنجا',
            'يكديگر',
            'كردم',
            'بيست',
            'بروز',
            'سپس',
            'رفته',
            'آورده',
            'نمايد',
            'باشيم',
            'گويند',
            'زياد',
            'خويش',
            'همواره',
            'گذاشته',
            'شش',
            'نداشته',
            'شناسي',
            'خواهيم',
            'آباد',
            'داشتن',
            'نظير',
            'همچون',
            'باره',
            'نكرده',
            'شان',
            'سابق',
            'هفت',
            'دانند',
            'جايي',
            'بی',
            'جز',
            'زیرِ',
            'رویِ',
            'سریِ',
            'تویِ',
            'جلویِ',
            'پیشِ',
            'عقبِ',
            'بالایِ',
            'خارجِ',
            'وسطِ',
            'بیرونِ',
            'سویِ',
            'کنارِ',
            'پاعینِ',
            'نزدِ',
            'نزدیکِ',
            'دنبالِ',
            'حدودِ',
            'برابرِ',
            'طبقِ',
            'مانندِ',
            'ضدِّ',
            'هنگامِ',
            'برایِ',
            'مثلِ',
            'بارة',
            'اثرِ',
            'تولِ',
            'علّتِ',
            'سمتِ',
            'عنوانِ',
            'قصدِ',
            'روب',
            'جدا',
            'کی',
            'که',
            'چیست',
            'هست',
            'کجا',
            'کجاست',
            'کَی',
            'چطور',
            'کدام',
            'آیا',
            'مگر',
            'چندین',
            'یک',
            'چیزی',
            'دیگر',
            'کسی',
            'بعری',
            'هیچ',
            'چیز',
            'جا',
            'کس',
            'هرگز',
            'یا',
            'تنها',
            'بلکه',
            'خیاه',
            'بله',
            'بلی',
            'آره',
            'آری',
            'مرسی',
            'البتّه',
            'لطفاً',
            'ّه',
            'انکه',
            'وقتیکه',
            'همین',
            'پیش',
            'مدّتی',
            'هنگامی',
            'مان', 'تان'
        ];

        $words = preg_split('/[\s,?.!]+/', $question, -1, PREG_SPLIT_NO_EMPTY);

        return array_filter($words, function ($word) use ($stopWords) {
            return !in_array($word, $stopWords) && strlen($word) > 2;
        });
    }

    private function buildContext(Collection $products, string $question): string
    {
        if ($products->isEmpty()) {
            return "No products found in the database.";
        }

        $context = "Product Database Information:\n\n";

        foreach ($products as $product) {
            $context .= "Product: {$product->name}\n";
            $context .= "- Price: $" . number_format($product->price, 2) . "\n";
            $context .= "- Category: " . ($product->category ?? 'N/A') . "\n";

            if ($product->description) {
                $context .= "- Description: " . substr($product->description, 0, 200) . "...\n";
            }

            if ($product->features && is_array($product->features)) {
                $context .= "- Features: " . implode(', ', array_slice($product->features, 0, 5)) . "\n";
            }

            $context .= "\n";
        }

        $context .= "\nTotal products available: " . Product::count() . "\n";
        $context .= "Price range: $" . number_format(Product::min('price'), 2) . " - $" . number_format(Product::max('price'), 2) . "\n";

        return $context;
    }

    private function generateAIResponse(string $question, string $context, string $language): string
    {
        $prompts = [
            'en' => "You are a helpful product assistant. Based on the following product data, answer the user's question naturally and conversationally. If the data doesn't contain enough information to answer the question, say so politely.\n\nContext:\n{$context}\n\nUser Question: {$question}\n\nAnswer:",
            'es' => "Eres un asistente de productos útil. Basado en los siguientes datos de productos, responde la pregunta del usuario de manera natural y conversacional. Si los datos no contienen suficiente información para responder la pregunta, dilo educadamente.\n\nContexto:\n{$context}\n\nPregunta del Usuario: {$question}\n\nRespuesta:",
            'fr' => "Vous êtes un assistant produit utile. En vous basant sur les données de produits suivantes, répondez à la question de l'utilisateur de manière naturelle et conversationnelle. Si les données ne contiennent pas assez d'informations pour répondre à la question, dites-le poliment.\n\nContexte:\n{$context}\n\nQuestion de l'Utilisateur: {$question}\n\nRéponse:",
            'de' => "Sie sind ein hilfreicher Produktassistent. Beantworten Sie basierend auf den folgenden Produktdaten die Frage des Benützers auf natürliche und konversationelle Weise. Wenn die Daten nicht genügend Informationen enthalten, um die Frage zu beantworten, sagen Sie dies höflich.\n\nKontext:\n{$context}\n\nFrage des Benutzers: {$question}\n\nAntwort:",
            'fa' => "شما یک دستیار مفید محصولات هستید. بر اساس داده‌های محصول زیر، به سوال کاربر به طور طبیعی و مکالمه‌ای پاسخ دهید. اگر داده‌ها حاوی اطلاعات کافی برای پاسخگویی به سوال نیستند، این را با ادب بگویید.\n\nبافتار:\n{$context}\n\nسوال کاربر: {$question}\n\nپاسخ:",
        ];

        $prompt = $prompts[$language] ?? $prompts['en'];

//        try {
        // For testing purposes, return a simple response without AI call
        if (env('OPENAI_API_KEY') === 'test_key') {
            return "Based on the available products, I found several electronics items in our database. We have products ranging from $" . number_format(Product::min('price'), 2) . " to $" . number_format(Product::max('price'), 2) . ". You can ask me about specific categories or price ranges!";
        }

        $response = OpenAI::chat()->create([
            'model' => 'gpt-5-nano', // می‌توانید از هر مدل پشتیبانی شده استفاده کنید
            'messages' => [
//                    ['role' => 'system', 'content' => $agent->instructions()],
                ['role' => 'user', 'content' => $prompt]
            ]
        ]);

        return $response->choices[0]->message->content ?? $this->getFallbackResponse($question, $language);
//        } catch (\Exception $e) {
//            Log::error('AI generation error: ' . $e->getMessage());
//            return $this->getFallbackResponse($question, $language);
//        }
    }

    private function getFallbackResponse(string $question, string $language): string
    {
        $responses = [
            'en' => "I'm having trouble processing your request right now. Please try again later or contact support for assistance with: '{$question}'",
            'es' => "Tengo problemas para procesar tu solicitud en este momento. Por favor, inténtalo de nuevo más tarde o contacta con soporte para ayuda con: '{$question}'",
            'fr' => "J'ai des difficultés à traiter votre demande en ce moment. Veuillez réessayer plus tard ou contacter le support pour une assistance avec: '{$question}'",
            'de' => "Ich habe Schwierigkeiten, Ihre Anfrage zu verarbeiten. Bitte versuchen Sie es später erneut oder kontaktieren Sie den Support für Hilfe bei: '{$question}'",
            'fa' => "من در حال حاضر در پردازش درخواست شما مشکل دارم. لطفاً بعداً دوباره تلاش کنید یا برای کمک با: '{$question}' با پشتیبانی تماس بگیرید",
        ];

        return $responses[$language] ?? $responses['en'];
    }
}
