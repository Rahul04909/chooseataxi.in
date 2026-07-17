<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'customer_name', 'bank_name', 'account_no', 'ifsc_code', 'branch_name', 'bank_account_status', 'upi_id', 'upi_status',
    ];
}
