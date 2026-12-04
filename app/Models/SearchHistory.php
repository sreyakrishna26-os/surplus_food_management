<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    protected $table = 'search_history';

    protected $primaryKey = 'search_id';

    protected $fillable = [
        'buyer_id',
        'search_keyword',
        'search_date',
    ];

    public function buyer()
    {
        return $this->belongsTo(buyers::class, 'buyer_id', 'buyer_id');
    }
}