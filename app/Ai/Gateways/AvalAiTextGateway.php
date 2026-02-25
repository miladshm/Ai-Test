<?php

namespace App\Ai\Gateways;

use Closure;
use Generator;
use Laravel\Ai\Contracts\Gateway\TextGateway;
use Laravel\Ai\Contracts\Providers\TextProvider;
use Laravel\Ai\Gateway\TextGenerationOptions;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\TextResponse;
use Laravel\Ai\Responses\Data\Usage;

class AvalAiTextGateway implements TextGateway
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('ai.providers.avalai.key');
        $this->baseUrl = config('ai.providers.avalai.url', 'https://api.avalai.ir/v1');
    }

    /**
     * @inheritDoc
     */
    public function generateText(TextProvider $provider, string $model, ?string $instructions, array $messages = [], array $tools = [], ?array $schema = null, ?TextGenerationOptions $options = null, ?int $timeout = null): TextResponse
    {
        $payload = [
            'model' => $model,
            'input' => $messages,
        ];

        // Add instructions if provided
        if ($instructions) {
            array_unshift($payload['instructions'], [
                'role' => 'system',
                'content' => $instructions
            ]);
        }

        // Add options
        if ($options) {
            if ($options->maxTokens) {
                $payload['max_tokens'] = $options->maxTokens;
            }
            if ($options->temperature !== null) {
                $payload['temperature'] = $options->temperature;
            }
            if ($options->topP !== null) {
                $payload['top_p'] = $options->topP;
            }
        }

        // Add tools if provided
        if (!empty($tools)) {
            $payload['tools'] = $tools;
            $payload['tool_choice'] = 'auto';
        }

        $response = $this->makeRequest('/responses', $payload);

        return new TextResponse(
            text: $response['output'][0]['content']['text'] ?? '',
            usage: new Usage(
                promptTokens: $response['usage']['total_tokens'],
                cacheWriteInputTokens: $response['usage']['output_tokens_details']['cached_tokens'],
                cacheReadInputTokens: $response['usage']['input_tokens_details']['cached_tokens'],
            ),
            meta: new Meta()
        );
    }

    /**
     * @inheritDoc
     */
    public function streamText(string $invocationId, TextProvider $provider, string $model, ?string $instructions, array $messages = [], array $tools = [], ?array $schema = null, ?TextGenerationOptions $options = null, ?int $timeout = null): Generator
    {
        // For now, return non-streaming response as a generator
        $response = $this->generateText($provider, $model, $instructions, $messages, $tools, $schema, $options, $timeout);

        yield [
            'type' => 'content',
            'content' => $response->text,
            'done' => true,
            'usage' => $response->usage
        ];
    }

    /**
     * @inheritDoc
     */
    public function onToolInvocation(Closure $invoking, Closure $invoked): TextGateway
    {
        // Return self for method chaining
        return $this;
    }

    private function makeRequest(string $endpoint, array $data): array
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $this->baseUrl . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \Exception("cURL Error: $error");
        }

        if ($httpCode !== 200) {
            throw new \Exception("HTTP Error: $httpCode - Response: $response");
        }

        return json_decode($response, true);
    }
}
