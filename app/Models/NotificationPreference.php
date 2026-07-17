<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'vehicle_types','trip_types','pickup_locations','drop_locations','is_enabled'
    ];

    protected $casts = [
        'vehicle_types'     => 'array',
        'trip_types'        => 'array',
        'pickup_locations'  => 'array',
        'drop_locations'    => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}