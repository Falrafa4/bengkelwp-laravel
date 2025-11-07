<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negotiation extends Model
{
    protected $table = 'negotiations';

    protected $fillable = [
        'offer_id',
        'negotiation_time',
        'negotiation_type',
        'price',
        'estimate',
        'note',
        'status'
    ];
}
