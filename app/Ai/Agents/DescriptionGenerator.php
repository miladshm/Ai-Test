<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Stringable;

class DescriptionGenerator implements Agent, Conversational, HasTools, HasStructuredOutput
{
    use Promptable;

    protected string $language = 'en';

    public function __construct(string $language = 'en')
    {
        $this->language = $language;
    }

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        $languageInstructions = [
            'en' => 'You are a professional copywriter specializing in product descriptions. Create compelling, persuasive, and engaging product descriptions that highlight benefits, features, and value propositions. Use marketing language that converts customers. Keep descriptions between 100-200 words unless specified otherwise.',
            'es' => 'Eres un redactor profesional especializado en descripciones de productos. Crea descripciones de productos convincentes, persuasivas y atractivas que destaquen beneficios, características y proposiciones de valor. Usa lenguaje de marketing que convierta a los clientes. Mantén las descripciones entre 100-200 palabras a menos que se especifique lo contrario.',
            'fr' => 'Vous êtes un rédacteur professionnel spécialisé dans les descriptions de produits. Créez des descriptions de produits convaincantes, persuasives et engageantes qui mettent en évidence les avantages, les caractéristiques et les propositions de valeur. Utilisez un langage marketing qui convertit les clients. Gardez les descriptions entre 100-200 mots sauf indication contraire.',
            'de' => 'Sie sind ein professioneller Texter, der auf Produktbeschreibungen spezialisiert ist. Erstellen Sie überzeugende, überzeugende und ansprechende Produktbeschreibungen, die Vorteile, Merkmale und Wertversprechen hervorheben. Verwenden Sie Marketing-Sprache, die Kunden konvertiert. Halten Sie die Beschreibungen zwischen 100-200 Wörtern, sofern nicht anders angegeben.',
            'fa' => 'شما یک کپی‌رایتر حرفه‌ای هستید که در توضیحات محصولات تخصص دارید. توضیحات محصولات متقاعدکننده، جذاب و هیجان‌انگیز ایجاد کنید که مزایا، ویژگی‌ها و پیشنهادات ارزش را برجسته کند. از زبان بازاریابی استفاده کنید که مشتریان را تبدیل کند. توضیحات را بین ۱۰۰ تا ۲۰۰ کلمه نگه دارید مگر اینکه غیر از این مشخص شده باشد.',
        ];

        return $languageInstructions[$this->language] ?? $languageInstructions['en'];
    }

    /**
     * Get the list of messages comprising the conversation so far.
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'description' => $schema->string()->required()->description('The generated product description'),
            'word_count' => $schema->integer()->description('The number of words in the description'),
        ];
    }
}
