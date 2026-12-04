<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tbl_nutritiondatabase extends Model
{
    protected $table = 'tbl_nutritiondatabase';

    protected $primaryKey = 'id';

    protected $fillable = [
        'food_code',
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
    ];

    public function foodMappings()
    {
        return $this->hasMany(
            tbl_foodnutrition::class,
            'nutrition_id',
            'id'
        );
    }
}
