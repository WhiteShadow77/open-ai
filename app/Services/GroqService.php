<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('groq.api-key');
    }

    /**
     * Send a prompt to the AI and return the text response.
     */
    public function chat(string $userMessage): string
    {
        $response = Http::withToken($this->apiKey)
            ->accept('application/json')
            ->post($this->baseUrl, [
                // You can change this model to whatever you have access to
                'model' => config('groq.model'),
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                    ['role' => 'user', 'content' => $userMessage],
                ],
            ]);

        // Error handling: if it fails, throw an exception
        if ($response->failed()) {
            throw new \Exception('AI Request failed: ' . $response->body());
        }

        // Return just the text content
        return $response->json('choices.0.message.content');
    }
}