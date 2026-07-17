<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if ($this->booking_car_details) {
            $this->booking_car_details = json_decode($this->booking_car_details);
        }
        if ($this->partner_car_details) {
            $this->partner_car_details = json_decode($this->partner_car_details);
        }

        $date1 = Carbon::now();
        $date2 = Carbon::parse($this->start_date . ' ' . $this->start_time);

        if ($date1->diffInMinutes($date2, false) > 180 && auth()->user()->id != $this->booking_user_id) {
            $this->phone = "7982458996";

            if (preg_match("/B2B/i", $this->order_no)) {
                if ($this->poster) {
                    $this->phone = $this->poster->phone;
                }
            }
        }

        if($this->carrier == "Yes") {
            $this->note = $this->note ? $this->note.' | Carrier hona chaiye' : 'Carrier hona chaiye';
        }

        return [
            'id' => $this->id,
            'booking_user_id' => $this->booking_user_id,
            'partner_id' => $this->partner_id,
            'driver_id' => $this->driver_id,
            'order_no' => $this->order_no,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'product_id' => $this->product_id,
            'booked_car' => $this->booking_car_details ? $this->booking_car_details->name : null,
            'booked_vehicle' => $this->booking_car_details ? $this->booking_car_details->tag_line : null,
            'type' => $this->type,
            'pickup' => $this->pickup,
            'drop' => json_decode($this->drop),
            'city' => $this->city,
            'package' => $this->package,
            'allowance' => $this->allowance,
            'carrier' => $this->carrier??'No',
            'toll' => $this->toll,
            'tax' => $this->tax,
            'total_kms' => $this->total_kms,
            'total_days' => $this->total_days,
            'extra_price_per_km' => $this->extra_price_per_km,
            'total' => round($this->due_amount),
            'vendor_price' => round($this->due_amount - $this->commission),
            // 'vendor_price' => $this->total - $this->commission,
            'commission' => $this->commission,
            'note' => $this->note,
            'start_date' => Carbon::parse($this->start_date)->format('M d, Y'),
            'start_time' => Carbon::parse($this->start_time)->format('h:i A'),
            'end_date' => Carbon::parse($this->end_date)->format('M d, Y'),
            'end_time' => Carbon::parse($this->end_time)->format('h:i A'),
            'status' => $this->status,
            'partner_name' => $this->partner ? $this->partner->name : null,
            'partner_phone' => $this->partner ? $this->partner->phone : null,
            'driver_name' => $this->driver ? $this->driver->name : null,
            'driver_phone' => $this->driver ? $this->driver->phone : null,
            'driver_car' => $this->partner_car_details ? $this->partner_car_details->name : null,
            'driver_vehicle_number' => $this->partner_car_details ? $this->partner_car_details->tag_line : null,
            'created_date' => Carbon::parse($this->created_at)->format('M d, Y'),
            'created_time' => Carbon::parse($this->created_at)->format('h:i A'),
            'updated_date' => Carbon::parse($this->updated_at)->format('M d, Y'),
            'updated_time' => Carbon::parse($this->updated_at)->format('h:i A'),
        ];
    }
}