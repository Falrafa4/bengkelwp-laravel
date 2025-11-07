<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'service_id',
        'order_date',
        'street_name',
        'district',
        'city/regency',
        'province',
        'postal_code',
        'detail_address',
        'estimate_time',
        'status'
    ];
}
