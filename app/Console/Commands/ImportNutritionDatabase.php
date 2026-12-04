<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportNutritionDatabase extends Command
{
    protected $signature = 'nutrition:import';

    protected $description = 'Import Indian food nutritional data from Excel files';

    public function handle()
    {
        $indbPath = storage_path('app/imports/INDB.xlsx');

        $namesPath = storage_path('app/imports/recipes_names.xlsx');

        // Check whether both files exist
        if (!file_exists($indbPath) || !file_exists($namesPath)) {
            $this->error('Excel files not found in storage/app/imports');

            return self::FAILURE;
        }

        $this->info('Reading nutritional Excel file...');

        $nutritionRows = $this->readExcel($indbPath);

        $this->info('Reading recipe names Excel file...');

        $nameRows = $this->readExcel($namesPath);

        // Create recipe code lookup
        $recipeMap = [];

        foreach ($nameRows as $row) {
            $code = trim((string) ($row['recipe_code'] ?? ''));

            if ($code !== '') {
                $recipeMap[$code] = $row;
            }
        }

        $records = [];

        foreach ($nutritionRows as $row) {

            $code = trim((string) ($row['food_code'] ?? ''));

            if ($code === '') {
                continue;
            }

            $recipe = $recipeMap[$code] ?? [];

            $records[] = [
                'food_code' => $code,

                'food_name' => $this->stringOrNull(
                    $row['food_name'] ?? null
                ),

                'recipe_name_org' => $this->stringOrNull(
                    $recipe['recipe_name_org'] ?? null
                ),

                'recipe_name' => $this->stringOrNull(
                    $recipe['recipe_name'] ?? null
                ),

                'primarysource' => $this->stringOrNull(
                    $row['primarysource'] ?? null
                ),

                // Nutritional values
                'energy_kcal' => $this->numberOrNull(
                    $row['energy_kcal'] ?? null
                ),

                'carb_g' => $this->numberOrNull(
                    $row['carb_g'] ?? null
                ),

                'protein_g' => $this->numberOrNull(
                    $row['protein_g'] ?? null
                ),

                'fat_g' => $this->numberOrNull(
                    $row['fat_g'] ?? null
                ),

                'freesugar_g' => $this->numberOrNull(
                    $row['freesugar_g'] ?? null
                ),

                'fibre_g' => $this->numberOrNull(
                    $row['fibre_g'] ?? null
                ),

                'sodium_mg' => $this->numberOrNull(
                    $row['sodium_mg'] ?? null
                ),

                // Serving information
                'servings_unit' => $this->stringOrNull(
                    $row['servings_unit'] ?? null
                ),

                'unit_serving_energy_kcal' => $this->numberOrNull(
                    $row['unit_serving_energy_kcal'] ?? null
                ),

                'unit_serving_carb_g' => $this->numberOrNull(
                    $row['unit_serving_carb_g'] ?? null
                ),

                'unit_serving_protein_g' => $this->numberOrNull(
                    $row['unit_serving_protein_g'] ?? null
                ),

                'unit_serving_fat_g' => $this->numberOrNull(
                    $row['unit_serving_fat_g'] ?? null
                ),

                'unit_serving_fibre_g' => $this->numberOrNull(
                    $row['unit_serving_fibre_g'] ?? null
                ),

                'created_at' => now(),

                'updated_at' => now(),
            ];
        }

        if (empty($records)) {
            $this->error('No nutritional records found.');

            return self::FAILURE;
        }

        // Import records in batches
        DB::transaction(function () use ($records) {

            foreach (array_chunk($records, 200) as $chunk) {

                DB::table('tbl_nutritiondatabase')->upsert(
                    $chunk,
                    ['food_code'],
                    [
                        'food_name',
                        'recipe_name_org',
                        'recipe_name',
                        'primarysource',
                        'energy_kcal',
                        'carb_g',
                        'protein_g',
                        'fat_g',
                        'freesugar_g',
                        'fibre_g',
                        'sodium_mg',
                        'servings_unit',
                        'unit_serving_energy_kcal',
                        'unit_serving_carb_g',
                        'unit_serving_protein_g',
                        'unit_serving_fat_g',
                        'unit_serving_fibre_g',
                        'updated_at',
                    ]
                );
            }
        });

        $total = DB::table('tbl_nutritiondatabase')->count();

        $this->info('Nutrition import completed successfully!');

        $this->info('Records processed: ' . count($records));

        $this->info('Total records in database: ' . $total);

        return self::SUCCESS;
    }

    // Read Excel file using its column headings
    private function readExcel(string $path): array
    {
        $spreadsheet = IOFactory::load($path);

        $sheet = $spreadsheet->getActiveSheet();

        $rows = $sheet->toArray(null, true, true, true);

        if (empty($rows)) {
            return [];
        }

        $headerRow = array_shift($rows);

        $headers = [];

        foreach ($headerRow as $column => $heading) {
            $headers[$column] = trim((string) $heading);
        }

        $data = [];

        foreach ($rows as $row) {

            $item = [];

            foreach ($headers as $column => $heading) {

                if ($heading === '') {
                    continue;
                }

                $item[$heading] = $row[$column] ?? null;
            }

            $data[] = $item;
        }

        $spreadsheet->disconnectWorksheets();

        return $data;
    }

    private function numberOrNull($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function stringOrNull($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        return trim((string) $value);
    }
}
