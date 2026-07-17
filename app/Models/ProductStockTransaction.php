<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStockTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'type', 'product_id', 'warehouse_id', 'purchase_id', 'order_id', 'cost', 'mrp', 'price', 'quantity', 'comment'
    ];
}
