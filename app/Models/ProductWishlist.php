<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductWishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'user_id','uuid'
    ];
}
