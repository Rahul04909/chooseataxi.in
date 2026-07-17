<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'message_id',
        'amount',
        'type',
        'recipient_id',
        'sender_id',
        'sender_name',
    ];
}
