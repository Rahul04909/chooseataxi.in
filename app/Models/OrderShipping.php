<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderShipping extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'logistic_partner_id', 'status', 'details', 'expected_delivery_date', 'discount_description', 'response'
    ];
}