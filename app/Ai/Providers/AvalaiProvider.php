<?php

namespace App\Ai\Providers;

use App\Ai\Gateways\AvalAiTextGateway;
use Laravel\Ai\Contracts\Gateway\FileGateway;
use Laravel\Ai\Contracts\Providers\TextProvider;
use Laravel\Ai\Gateway\FakeTextGateway;
use Laravel\Ai\Gateway\Prism\PrismGateway;
use Laravel\Ai\Gateway\VoyageAiGateway;
use Laravel\Ai\Providers\OpenAiProvider;
use Laravel\Ai\Providers\Provider;
use Laravel\Ai\Contracts\Gateway\TextGateway;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\TextResponse;
use Laravel\Ai\Responses\Data\Usage;

class AvalaiProvider extends OpenAiProvider
{
    public function textGateway(): TextGateway
    {
        return new AvalAiTextGateway();
    }
}
