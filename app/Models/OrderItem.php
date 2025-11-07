<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'orders_item';

    protected $fillable = [
        'order_number',
        'item_name',
        'image_design',
        'material',
        'quantity'
    ];
}
