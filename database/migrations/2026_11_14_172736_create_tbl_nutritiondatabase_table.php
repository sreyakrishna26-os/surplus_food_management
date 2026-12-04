
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_nutritiondatabase', function (Blueprint $table) {
            $table->id();

            $table->string('food_code')->unique();
            $table->string('food_name');
            $table->string('recipe_name_org')->nullable();
            $table->string('recipe_name')->nullable();
            $table->string('primarysource')->nullable();

            // Nutritional values per 100 grams
            $table->decimal('energy_kcal', 12, 4)->nullable();
            $table->decimal('carb_g', 12, 4)->nullable();
            $table->decimal('protein_g', 12, 4)->nullable();
            $table->decimal('fat_g', 12, 4)->nullable();
            $table->decimal('freesugar_g', 12, 4)->nullable();
            $table->decimal('fibre_g', 12, 4)->nullable();
            $table->decimal('sodium_mg', 12, 4)->nullable();

            // Serving information
            $table->string('servings_unit')->nullable();
            $table->decimal('unit_serving_energy_kcal', 12, 4)->nullable();
            $table->decimal('unit_serving_carb_g', 12, 4)->nullable();
            $table->decimal('unit_serving_protein_g', 12, 4)->nullable();
            $table->decimal('unit_serving_fat_g', 12, 4)->nullable();
            $table->decimal('unit_serving_fibre_g', 12, 4)->nullable();

            $table->timestamps();

            $table->index('food_name');
            $table->index('recipe_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_nutritiondatabase');
    }
};
