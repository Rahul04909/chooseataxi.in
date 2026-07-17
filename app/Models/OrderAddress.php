<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    use HasFactory;

    protected $fillable = [
       'order_id', 'shipping_first_name', 'shipping_last_name', 'shipping_phone_code', 'shipping_phone', 'shipping_email', 'shipping_address', 'shipping_address2', 'shipping_city', 'shipping_state', 'shipping_country', 'shipping_state_id', 'shipping_country_id', 'address', 'billing_first_name', 'billing_last_name', 'billing_phone_code', 'billing_phone', 'billing_email', 'billing_address', 'billing_address2', 'billing_city', 'billing_state', 'billing_country', 'billing_state_id', 'billing_country_id', 'company_name', 'company_gst_no','shipping_pin_code','billing_pin_code'
    ];

    protected function createRecord($orderId, $request)
    {
        return self::create([
            'order_id' => $orderId,
            'shipping_first_name' => $request->shipping_first_name,
            'shipping_last_name' => $request->shipping_last_name,
            'shipping_phone_code' => $request->shipping_phone_code,
            'shipping_phone' => $request->shipping_phone,
            'shipping_email' => $request->shipping_email,
            'shipping_address' => $request->shipping_address,
            'shipping_address2' => $request->shipping_address2,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_country' => $request->shipping_country,
            'shipping_state_id' => $request->shipping_state_id,
            'shipping_country_id' => $request->shipping_country_id,
            'shipping_pin_code' => $request->shipping_pin_code,
            'address' => $request->address,
            'billing_first_name' => $request->billing_first_name,
            'billing_last_name' => $request->billing_last_name,
            'billing_phone_code' => $request->billing_phone_code,
            'billing_phone' => $request->billing_phone,
            'billing_email' => $request->billing_email,
            'billing_address' => $request->billing_address,
            'billing_address2' => $request->billing_address2,
            'billing_city' => $request->billing_city,
            'billing_state' => $request->billing_state,
            'billing_country' => $request->billing_country,
            'billing_state_id' => $request->billing_state_id,
            'billing_country_id' => $request->billing_country_id,
            'billing_pin_code' => $request->billing_pin_code,
            'company_name' => $request->company_name,
            'company_gst_no' => $request->company_gst_no,
        ]);
    }
}
