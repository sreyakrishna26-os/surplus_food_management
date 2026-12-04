<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tbl_foodnutrition extends Model
{
    protected $table = 'tbl_foodnutrition';

    protected $primaryKey = 'id';

    protected $fillable = [
        'food_id',
        'nutrition_id',
        'match_type',
        'match_confidence',
        'ai_explanation',
        'analyzed_at',
    ];

    protected $casts = [
        'match_confidence' => 'decimal:2',
        'analyzed_at' => 'datetime',
    ];

    public function food()
    {
        return $this->belongsTo(
            tbl_food::class,
            'food_id',
            'food_id'
        );
    }

    public function nutrition()
    {
        return $this->belongsTo(
            tbl_nutritiondatabase::class,
            'nutrition_id',
            'id'
        );
    }
}
