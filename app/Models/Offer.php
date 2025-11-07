<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $table = 'offers';

    protected $fillable = [
        'order_number',
        'letter',
        'price',
        'estimate_time',
        'offer_date',
        'offer_time',
        'status'
    ];
}
