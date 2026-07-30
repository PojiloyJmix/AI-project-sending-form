<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    public function generateClientReply(array $data): string
    {
        $fallback = 
            "Мы получили ваше обращение и скоро свяжемся с вами.";

        try {

            $response = Http::withHeaders([
                'Authorization' => 
                    'Bearer ' . config('services.groq.key'),

                'Content-Type' => 'application/json',

            ])
            ->timeout(60)
            ->post(
                'https://api.groq.com/openai/v1/chat/completions',
                [

                    'model' => config('services.groq.model'),

                    'messages' => [

                        [
                            'role' => 'system',
                            'content' =>
                                'Ты помощник сайта разработчика. 
                                 Создай короткий дружелюбный ответ клиенту.
                                 Не используй приветствие и подпись.
                                 Максимум 3 предложения.
                                 
                                Правила:
                                - русский язык
                                - максимум 3 предложения
                                - дружелюбный стиль
                                - не добавляй подпись'
                        ],

                        [
                            'role' => 'user',
                            'content' =>
                                "Имя клиента: {$data['name']}
                                 
                                 Сообщение:
                                 {$data['message']}"
                        ]

                    ],

                    'temperature' => 0.7,
                    'max_tokens' => 150
                ]
            );


            if ($response->successful()) {

                return trim(
                    $response->json(
                        'choices.0.message.content'
                    )
                );

            }


        } catch (\Throwable $e) {

            Log::error(
                'AI error: '.$e->getMessage()
            );

        }


        return $fallback;
    }
}