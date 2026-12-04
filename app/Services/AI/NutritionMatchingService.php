<?php

namespace App\Services\AI;

use App\Models\tbl_food;
use App\Models\tbl_nutritiondatabase;
use App\Models\tbl_foodnutrition;

class NutritionMatchingService
{
    protected $groq;

    public function __construct(GroqService $groq)
    {
        $this->groq = $groq;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Food Names
    |--------------------------------------------------------------------------
    */

    private function normalizeName($name)
    {
        $name = strtolower(trim($name));

        $name = preg_replace('/[^a-z0-9\s]/', ' ', $name);

        $name = preg_replace('/\s+/', ' ', $name);

        return trim($name);
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Name Similarity
    |--------------------------------------------------------------------------
    */

    private function calculateSimilarity($foodName, $candidateName)
    {
        $foodName = $this->normalizeName($foodName);

        $candidateName = $this->normalizeName($candidateName);

        if ($foodName === $candidateName) {
            return 100;
        }

        similar_text(
            $foodName,
            $candidateName,
            $percentage
        );

        // Give priority to matching complete food names
        if (
            strpos($candidateName, $foodName) !== false ||
            strpos($foodName, $candidateName) !== false
        ) {
            $percentage = max($percentage, 90);
        }

        return round($percentage, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Find Nutrition Candidates
    |--------------------------------------------------------------------------
    */

    private function findCandidates($foodName)
    {
        $records = tbl_nutritiondatabase::select(
            'id',
            'food_name',
            'recipe_name'
        )->get();

        $candidates = [];

        foreach ($records as $record) {

            $foodScore = $this->calculateSimilarity(
                $foodName,
                $record->food_name
            );

            $recipeScore = $this->calculateSimilarity(
                $foodName,
                $record->recipe_name ?? ''
            );

            $score = max(
                $foodScore,
                $recipeScore
            );

            if ($score >= 20) {

                $candidates[] = [
                    'id' => $record->id,

                    'food_name' => $record->food_name,

                    'recipe_name' => $record->recipe_name,

                    'similarity_score' => $score,
                ];
            }
        }

        // Highest similarity first
        usort($candidates, function ($a, $b) {

            return $b['similarity_score']
                <=> $a['similarity_score'];

        });

        // Send only the best 12 candidates to AI
        return array_slice($candidates, 0, 12);
    }

    /*
    |--------------------------------------------------------------------------
    | Match Registered Food With Nutrition Database
    |--------------------------------------------------------------------------
    */

    public function matchFood(tbl_food $food)
    {
        $foodName = $food->food_name;

        /*
        |--------------------------------------------------------------------------
        | Find Matching Nutrition Records
        |--------------------------------------------------------------------------
        */

        $candidates = $this->findCandidates($foodName);

        /*
        |--------------------------------------------------------------------------
        | No Matching Records
        |--------------------------------------------------------------------------
        */

        if (empty($candidates)) {

            return $this->saveMatch(
                $food->food_id,
                null,
                'unavailable',
                0,
                'No suitable nutrition record was found.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Check Exact Name Match First
        |--------------------------------------------------------------------------
        */

        $normalizedFoodName = $this->normalizeName(
            $foodName
        );

        foreach ($candidates as $candidate) {

            $databaseFoodName = $this->normalizeName(
                $candidate['food_name']
            );

            $databaseRecipeName = $this->normalizeName(
                $candidate['recipe_name'] ?? ''
            );

            if (
                $normalizedFoodName === $databaseFoodName ||
                (
                    $databaseRecipeName !== '' &&
                    $normalizedFoodName === $databaseRecipeName
                )
            ) {

                return $this->saveMatch(
                    $food->food_id,
                    $candidate['id'],
                    'exact',
                    100,
                    'The registered food name exactly matches the nutrition database.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Ask Groq AI To Analyse Similar Records
        |--------------------------------------------------------------------------
        */

        $aiResult = $this->groq->matchNutrition(
            $foodName,
            $candidates
        );

        /*
        |--------------------------------------------------------------------------
        | AI Failed Or Returned Invalid Response
        |--------------------------------------------------------------------------
        */

        if (!is_array($aiResult)) {

            return $this->saveMatch(
                $food->food_id,
                null,
                'unavailable',
                0,
                'AI matching could not be completed. Nutrition information is unavailable.'
            );
        }

        $matchType = $aiResult['match_type'] ?? 'unavailable';

        $nutritionId = $aiResult['nutrition_id'] ?? null;

        $confidence = $aiResult['confidence'] ?? 0;

        $explanation = $aiResult['explanation']
            ?? 'No reliable nutrition match was identified.';

        /*
        |--------------------------------------------------------------------------
        | Validate AI Response
        |--------------------------------------------------------------------------
        */

        if (!in_array(
            $matchType,
            ['exact', 'similar', 'unavailable'],
            true
        )) {

            $matchType = 'unavailable';
        }

        if (
            $matchType === 'unavailable' ||
            !is_numeric($confidence) ||
            !is_numeric($nutritionId)
        ) {

            return $this->saveMatch(
                $food->food_id,
                null,
                'unavailable',
                0,
                $explanation
            );
        }

        $confidence = max(
            0,
            min(100, (float) $confidence)
        );

        // Do not accept low-confidence AI matches
        if ($confidence < 70) {

            return $this->saveMatch(
                $food->food_id,
                null,
                'unavailable',
                0,
                'The AI matching confidence was too low. Nutrition information is unavailable.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ensure AI Selected An Existing Candidate
        |--------------------------------------------------------------------------
        */

        $validCandidate = collect($candidates)->first(
            function ($candidate) use ($nutritionId) {

                return (int) $candidate['id'] === (int) $nutritionId;

            }
        );

        if (!$validCandidate) {

            return $this->saveMatch(
                $food->food_id,
                null,
                'unavailable',
                0,
                'AI returned an invalid nutrition record. Matching was rejected.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AI Cannot Claim Exact Without Exact Name Match
        |--------------------------------------------------------------------------
        */

        if ($matchType === 'exact') {
            $matchType = 'similar';
        }

        if ($matchType === 'similar') {

            return $this->saveMatch(
                $food->food_id,
                $nutritionId,
                'similar',
                $confidence,
                $explanation
            );
        }

        return $this->saveMatch(
            $food->food_id,
            null,
            'unavailable',
            0,
            'No reliable nutrition match was identified.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Save Nutrition Matching Result
    |--------------------------------------------------------------------------
    */

    private function saveMatch(
        $foodId,
        $nutritionId,
        $matchType,
        $confidence,
        $explanation
    ) {

        return tbl_foodnutrition::updateOrCreate(

            [
                'food_id' => $foodId,
            ],

            [
                'nutrition_id' => $nutritionId,

                'match_type' => $matchType,

                'match_confidence' => $confidence,

                'ai_explanation' => $explanation,

                'analyzed_at' => now(),
            ]
        );
    }
}
