<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferCab extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id', 'product_id', 'user_id', 'pickup', 'drop', 'start_date', 'start_time', 'end_date', 'end_time', 'total_kms', 'type', 'toll', 'tax', 'night_charges', 'driver_allowance', 'parking'
    ];
}