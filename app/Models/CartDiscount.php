<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'uuid', 'discount_name', 'discount_code', 'discount_amount', 'discount_description'
    ];
}