<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'type','cost','mrp','quantity','previous_cost','previous_quantity', 'available_stock', 'average_cost', 'name', 'description', 'product_id', 'purchase_id', 'order_id'
    ];
}
