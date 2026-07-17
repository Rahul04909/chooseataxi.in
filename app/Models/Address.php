<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
       'user_id', 'shipping_first_name', 'shipping_last_name', 'shipping_phone_code', 'shipping_phone', 'shipping_email', 'shipping_address', 'shipping_address2', 'shipping_city', 'shipping_state', 'shipping_country', 'shipping_state_id', 'shipping_country_id', 'address', 'billing_first_name', 'billing_last_name', 'billing_phone_code', 'billing_phone', 'billing_email', 'billing_address', 'billing_address2', 'billing_city', 'billing_state', 'billing_country', 'billing_state_id', 'billing_country_id', 'company_name', 'company_gst_no', 'default','shipping_pin_code','billing_pin_code'
    ];

    protected function rules(Request $request)
    {
        $fields = [
            'shipping_first_name' => 'required|string',
            'shipping_last_name' => 'required|string',
            'shipping_phone_code' => 'required|string',
            'shipping_phone' => 'required|string',
            'shipping_email' => 'required|string',
            'shipping_address' => 'required|string',
            'shipping_address2' => 'nullable|string',
            'shipping_city' => 'required|string',
            'shipping_state_id' => 'required|numeric',
            'shipping_country_id' => 'required|numeric',
            'shipping_pin_code' => 'required|numeric',
            'company_name' => 'nullable|string',
            'company_gst_no' => 'nullable|string',
            'shipping_default' => 'nullable|string',
            'address' => 'required|in:1,2',
        ];
        if($request->address == 2) {
            $fields = array_merge($fields, [
                'billing_first_name' => 'required|string',
                'billing_last_name' => 'required|string',
                'billing_phone_code' => 'required|string',
                'billing_phone' => 'required|string',
                'billing_email' => 'required|string',
                'billing_address' => 'required|string',
                'billing_address2' => 'nullable|string',
                'billing_city' => 'required|string',
                'billing_state_id' => 'required|numeric',
                'billing_country_id' => 'required|numeric',
                'billing_pin_code' => 'required|numeric',
            ]);
        } else {
            $request->billing_first_name = $request->shipping_first_name;
            $request->billing_last_name = $request->shipping_last_name;
            $request->billing_phone_code = $request->shipping_phone_code;
            $request->billing_phone = $request->shipping_phone;
            $request->billing_email = $request->shipping_email;
            $request->billing_address = $request->shipping_address;
            $request->billing_address2 = $request->shipping_address2;
            $request->billing_city = $request->shipping_city;
            $request->billing_state = $request->shipping_state;
            $request->billing_country = $request->shipping_country;
            $request->billing_state_id = $request->shipping_state_id;
            $request->billing_country_id = $request->shipping_country_id;
            $request->billing_pin_code = $request->shipping_pin_code;
        }
        return $fields;
    }

    protected function inputs($request, $userId)
    {
        return $inputs = [
            'user_id' => $userId,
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
            'default' => $request->default,
        ];
    }

    protected function storeRecord($request, $userId)
    {
        if($request->default) {
            self::where('user_id', $userId)->update(['default' => null]);
        }
        $inputs = [
            'user_id' => $userId,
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
            'company_name' => $request->company_name,
            'company_gst_no' => $request->company_gst_no,
            'default' => $request->default,
        ];
        if($request->id) {
            self::where(['user_id' => $userId, 'id' => $request->id])->update($inputs);
        } else {
            self::create($inputs);
        }
    }
}