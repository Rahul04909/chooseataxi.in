<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UserTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','order_id','name','amount','status','description'
    ];

    public static function getQuery(Request $request, $conditions = [])
    {
        $transactions = self::select(['user_transactions.id','user_transactions.name','user_transactions.amount','user_transactions.status','user_transactions.description','user_transactions.created_at','orders.order_no']);

        $transactions->leftJoin('orders', function ($join) {
            $join->on('user_transactions.order_id', '=', 'orders.id');
        })->where('user_transactions.user_id', auth()->id())->orderBy('user_transactions.id', 'desc');

        return $transactions;
    }
}
