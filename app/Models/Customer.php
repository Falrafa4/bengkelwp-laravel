<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $primaryKey = 'customer_id';
    protected $table = 'customers';

    protected $fillable = [
        'email',
        'customer_name',
        'password',
        'phone',
        'account_type',
        'company_name',
        'role'
    ];
}
