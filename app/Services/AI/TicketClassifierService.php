<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Cache;

class TicketClassifierService
{
    
    public function classify(string $message): ?array
    {
        $cacheKey = 'ticket_classification_' . md5($message);

         if ($cached = Cache::get($cacheKey)) {
            return $cached;
        }
        try {
            $response = OpenAI::chat()->create([
                'model' => config('openai.model', 'gpt-4o-mini'),
                'response_format' => ['type' => 'json_object'], 
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a support ticket classifier. Analyze the following support ticket message and respond with a JSON object containing exactly two fields:
                        1. "summary": A brief summary of the issue (1-2 sentences max).
                        2. "category": Exactly one of: "Billing", "Technical", "General".
                        Respond ONLY with the JSON object, no other text.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
            ]);

            $content = $response->choices[0]->message->content;
            $result = json_decode($content, true);

            if (
                isset($result['summary'], $result['category']) &&
                in_array($result['category'], ['Billing', 'Technical', 'General'])
            ) {
                Cache::put($cacheKey, $result, now()->addHours(24));
                return $result;
            }

            Log::warning('error ai returned unexpected format', ['response' => $content]);
            return null;

        } catch (\Exception $e) {
            Log::error('AI classification failed', [
                'error' => $e->getMessage(),
                'message' => $message,
            ]);

            return null;
        }
     
    }
}
