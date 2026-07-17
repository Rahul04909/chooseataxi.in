<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'message_id',
        'message',
        'type',
        'recipient_id',
        'sender_id',
        'sender_name',
        'is_sent',
        'is_delivered',
        'is_read',
        'custom_data',
    ];

    protected $casts = [
        'custom_data' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
