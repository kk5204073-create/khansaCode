<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
        protected $fillable = [
        'customer_name', 'email', 'phone', 'address', 'total_amount', 'items', 'status'
    ];
 
    // Cast 'items' column to array automatically
    protected $casts = [
        'items' => 'array'
    ];

}
