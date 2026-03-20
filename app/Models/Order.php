<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

protected $fillable = [
    'name',
    'phone',
    'email',
    'storeName',
    'address',
    'products',
    'status',
    'subTotal',
    'gst',
    'deliveryCharges',
    'discount',
    'totalAmount'
];


protected $casts = [
    'products' => 'array',
    'subTotal' => 'decimal:2',
    'gst' => 'decimal:2',
    'deliveryCharges' => 'decimal:2',
    'discount' => 'decimal:2',
    'totalAmount' => 'decimal:2',
];


}