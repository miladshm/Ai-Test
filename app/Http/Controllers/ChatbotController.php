<?php

namespace App\Http\Controllers;

use App\Services\ProductChatbotService;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ProductChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function index()
    {
        return view('chatbot.index');
    }

    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'language' => 'nullable|string|in:en,es,fr,de,fa',
        ]);

        $language = $validated['language'] ?? 'en';
        $response = $this->chatbotService->analyzeAndRespond($validated['message'], $language);

        return response()->json([
            'response' => $response,
            'timestamp' => now()->toISOString(),
        ]);
    }
}
