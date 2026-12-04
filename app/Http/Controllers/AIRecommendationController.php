<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AI\GroqService;

class AIRecommendationController extends Controller
{
    protected $groqService;

    public function __construct(GroqService $groqService)
    {
        $this->groqService = $groqService;
    }

    public function testAI()
    {
        $prompt = "Give me a simple recommendation for a buyer looking for affordable surplus food.";

        $recommendation = $this->groqService->generateRecommendation($prompt);

        if (!$recommendation) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to get a response from Groq.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'recommendation' => $recommendation
        ]);
    }
}