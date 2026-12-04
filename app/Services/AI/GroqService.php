<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class GroqService
{
    /*
    |--------------------------------------------------------------------------
    | Existing AI Food Recommendation Method
    |--------------------------------------------------------------------------
    */

    public function generateRecommendation($prompt)
    {
        try {

            $response = Http::withToken(
                config('services.groq.key')
            )
            ->timeout(15)
            ->connectTimeout(10)
            ->post(
                'https://api.groq.com/openai/v1/chat/completions',
                [
                    'model' => 'openai/gpt-oss-20b',

                    'messages' => [
                        [
                            'role' => 'system',
                            'content' =>
                                'You are an AI assistant for a surplus food management system. Recommend suitable food items to buyers based on their requirements. Give simple and useful recommendations.'
                        ],

                        [
                            'role' => 'user',
                            'content' => $prompt
                        ],
                    ],

                    'temperature' => 0.7,
                    'max_tokens' => 500,
                ]
            );

            if ($response->failed()) {
                return null;
            }

            return $response->json(
                'choices.0.message.content'
            );

        } catch (ConnectionException $e) {

            return null;

        } catch (\Exception $e) {

            return null;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | AI Nutrition Matching Method
    |--------------------------------------------------------------------------
    */

    public function matchNutrition($foodName, $candidates)
    {
        try {

            $prompt = [
                'registered_food_name' => $foodName,

                'available_nutrition_records' => $candidates,

                'instructions' => [
                    'Select only from the supplied nutrition records.',
                    'Never invent a nutrition ID.',
                    'Never invent nutritional values.',
                    'Do not assume ingredients that are not provided.',
                    'Use exact only when the food name genuinely matches.',
                    'Use similar only when the candidate is a reasonable food-name match.',
                    'If multiple food variations are possible, return unavailable.',
                    'For example, plain samoosa cannot identify whether it is potato, vegetable or meat.',
                    'For example, plain biriyani cannot identify whether it is vegetable or meat.',
                    'If the food cannot be identified reliably, return unavailable.',
                    'Return only valid JSON without Markdown.'
                ],

                'required_output' => [
                    'nutrition_id' => 'integer or null',
                    'match_type' => 'exact, similar or unavailable',
                    'confidence' => 'number between 0 and 100',
                    'explanation' => 'short explanation'
                ]
            ];

            $response = Http::withToken(
                config('services.groq.key')
            )
            ->timeout(20)
            ->connectTimeout(10)
            ->post(
                'https://api.groq.com/openai/v1/chat/completions',
                [
                    'model' => 'openai/gpt-oss-20b',

                    'messages' => [
                        [
                            'role' => 'system',
                            'content' =>
                                'You are a careful food nutrition matching assistant. Match food names only with the supplied database records. Never guess ingredients or nutritional values. If a food has multiple possible variations, choose unavailable instead of guessing. Return only valid JSON.'
                        ],

                        [
                            'role' => 'user',
                            'content' => json_encode(
                                $prompt,
                                JSON_UNESCAPED_UNICODE
                            )
                        ],
                    ],

                    'temperature' => 0.1,

                    'max_tokens' => 300,
                ]
            );

            if ($response->failed()) {
                return null;
            }

            $content = $response->json(
                'choices.0.message.content'
            );

            if (!$content) {
                return null;
            }

            // Remove Markdown code formatting if returned
            $content = trim($content);

            $content = preg_replace(
                '/^```(?:json)?\s*|\s*```$/i',
                '',
                $content
            );

            $result = json_decode(
                $content,
                true
            );

            if (!is_array($result)) {
                return null;
            }

            return $result;

        } catch (ConnectionException $e) {

            return null;

        } catch (\Exception $e) {

            return null;
        }
    }
}
