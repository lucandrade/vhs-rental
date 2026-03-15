<?php

namespace App\Http\Controllers;

use App\Chatbot\ChatbotResponse;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotService $service,
    ) {}

    public function prompt(Request $request)
    {
        if (!$request->input('prompt')) {
            return response()->json(ChatbotResponse::text('Prompt is required'));
        }

        try {
            $response = $this->service->processPrompt($request->input('prompt'));
            return response()->json($response);
        } catch (\Throwable $e) {
            Log::error('Error processing prompt', [
                'prompt' => $request->input('prompt'),
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);

            return response()->json(ChatbotResponse::text('Unknown error occurred'));
        }
    }

    public function callFunction(Request $request)
    {
        if (!$request->input('chatbot_function') || !$request->input('params')) {
            return response()->json(ChatbotResponse::text('Invalid request'));
        }

        try {
            $response = $this->service->callFunction($request->input('chatbot_function'), $request->input('params'));

            if (!$response) {
                return response()->json(ChatbotResponse::text('Function not available'));
            }

            return response()->json($response);
        } catch (\Throwable $e) {
            Log::error('Error processing prompt', [
                'prompt' => $request->input('prompt'),
                'e' => $e->getMessage(),
                'ex' => $e->getTraceAsString(),
            ]);

            return response()->json(ChatbotResponse::text('Unknown error occurred'));
        }
    }
}
