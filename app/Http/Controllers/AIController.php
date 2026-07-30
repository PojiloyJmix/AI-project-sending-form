<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    public function handleForm(Request $request)
    {
        // Валидация
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:50',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:5|max:5000',
        ]);

        // Логируем обращение
        Log::channel('api')->info('Новая заявка с формы', $validated);

        // Fallback ответ, если AI недоступен
        $aiResponse = 'Спасибо за ваше обращение! Мы свяжемся с вами в ближайшее время.';

        try {

            $key = config('services.groq.key');
            $model = config('services.groq.model');

            if (!$key) {

                Log::error('GROQ_API_KEY не найден в .env');

            } else {

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $key,
                    'Content-Type'  => 'application/json',
                ])
                ->timeout(60)
                ->post(
                    'https://api.groq.com/openai/v1/chat/completions',
                    [
                        'model' => $model,

                        'messages' => [
                            [
                                'role' => 'system',
                                'content' =>
                                    'Ты вежливый ассистент поддержки сайта разработчика. ' .
                                    'Отвечай коротко, дружелюбно и только на русском языке.',
                            ],
                            [
                                'role' => 'user',
                                'content' =>
                                    "Пользователь {$validated['name']} ({$validated['email']}) написал:\n\n" .
                                    "{$validated['message']}\n\n" .
                                    "Сгенерируй короткий ответ клиенту (1-2 предложения).",
                            ],
                        ],

                        'temperature' => 0.7,
                        'max_tokens' => 150,
                    ]
                );


                if ($response->successful()) {

                    $generated = $response->json('choices.0.message.content');

                    if ($generated) {
                        $aiResponse = trim($generated);
                    }

                } else {

                    Log::warning('Groq API error', [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);

                }
            }


        } catch (\Throwable $e) {

            Log::error('Groq exception: ' . $e->getMessage());

            // оставляем fallback
        }


        return response()->json([
            'success' => true,
            'message' => $aiResponse,
        ]);
    }
}

