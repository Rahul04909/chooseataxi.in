<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_id', 'option_id', 'type'
    ];
}