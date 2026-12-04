<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tbl_feedback extends Model
{
    protected $table = 'tbl_feedback';

    protected $primaryKey = 'feedback_id';

    protected $fillable = [
        'request_id',
        'buyer_id',
        'rating',
        'freshness_rating',
        'quality_rating',
        'packaging_rating',
        'comments',
        'feedback_date',
    ];

    protected $casts = [
        'feedback_date' => 'datetime',
    ];

    public function purchaseRequest()
    {
        return $this->belongsTo(
            tbl_purchaserequest::class,
            'request_id',
            'request_id'
        );
    }

    public function buyer()
    {
        return $this->belongsTo(
            tbl_buyer::class,
            'buyer_id',
            'buyer_id'
        );
    }
}
