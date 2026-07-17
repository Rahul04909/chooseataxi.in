<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UserPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'payment_order_id', 'status', 'days', 'type', 'order_id', 'driver_id', 'partner_product_id',
    ];

    public static function getQuery(Request $request, $conditions = [])
    {
        $payments = self::select(['user_payments.id', 'order_payments.payment_id', 'order_payments.payment_order_id', 'order_payments.amount', 'order_payments.status', 'order_payments.created_at']);

        $payments->join('order_payments', function ($join) {
            $join->on('user_payments.payment_order_id', '=', 'order_payments.payment_order_id');
        })->where('user_payments.user_id', auth()->id())->orderBy('user_payments.id', 'desc');

        return $payments;
    }
}
