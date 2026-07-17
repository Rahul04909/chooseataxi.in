<?php
namespace App\Http\Resources\Api\Partner\V2;

use App\Http\Resources\Api\Partner\V2\OrderReviewResource;
use Illuminate\Http\Resources\Json\JsonResource;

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
        // $user           = $this->user_id ? $this->user : null;
        // $creator        = $this->creator_id ? $this->creator : null;
        // $partner        = $this->partner_id ? $this->partner : null;
        // $driver         = $this->driver_id ? $this->driver : null;
        // $product        = $this->product_id ? $this->product : null;
        // $partnerProduct = $this->partner_product_id ? $this->partnerProduct : null;
        $drop       = [];
        $pickupSort = shortAddressV2($this->pickup);
        $share      = 'Required 🙏 Required

🏘️ Pickup:-  ' . $pickupSort . '
';
        if (in_array($this->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
            foreach ($this->drop as $item) {
                $drop[] = shortAddressV2($item->drop);
            }
            foreach ($drop as $item) {
                $share .= '
🛣️ ' . (end($drop) == $item ? 'Drop' : 'Stop') . ':-   ' . $item . '
';
            }
        } else {
            $share .= '
🛣️ City:-   ' . $this->city . '
🛄 Trip:-   ' . $this->package . '
';
        }
        if ($this->carrier == 'Yes') {
            $note = $this->note ?? "";
        } else {
            $note = $this->note ?? "";
        }
        $share .= '
🚕 Taxi:-      ' . @$this->product->name . '
🗓️ Date:-      ' . $this->start_date->format('M d, Y') . '
🕙 Time:-      ' . $this->start_time->format('h:i A') . '
💰 Toll:-      ' . $this->toll . '
💰 Tax:-       ' . $this->tax . '
🅿️ Parking:-   ' . $this->parking . '

⚠️ Note:-    Reference or Advance

ज्यादा से ज्यादा बूकिंग accept करने या पोस्ट करने के लिए नीचे दिए लिंक को ओपन करके ऐप को Download करे

👇👇👇👇👇👇👇👇

https://play.google.com/store/apps/details?id=in.chooseataxi.partner';
        $hasPlan = auth()->user()->plan ? true : false;
        return [
            'has_plan'                   => $hasPlan,
            'id'                         => $this->id,
            'booking_id'                 => $this->order_no,
            'contact_name'               => $this->name,
            'contact_email'              => $this->email,
            'contact_phone_code'         => $this->phone_code,
            'contact_phone'              => $this->phone,
            'pickup'                     => $this->pickup,
            'pickup_sort'                => $pickupSort,
            'plat'                       => $this->plat,
            'plng'                       => $this->plng,
            'drop'                       => $this->drop,
            'drop_sort'                  => $drop,
            'stops'                      => count($drop) - 1,
            'package_id'                 => $this->package_id,
            'package'                    => $this->package,
            'city_id'                    => $this->city_id,
            'city'                       => $this->city,
            'type'                       => $this->type,
            'total_days'                 => $this->total_days,
            'start_date'                 => $this->start_date->format('M d, Y'),
            'start_time'                 => $this->start_time->format('h:i A'),
            'end_date'                   => $this->end_date->format('M d, Y'),
            'end_time'                   => $this->end_time->format('h:i A'),
            'cab_toll'                   => $this->toll,
            'cab_tax'                    => $this->tax,
            'cab_start_date'             => $this->start_date->format('Y-m-d'),
            'cab_start_time'             => $this->start_time->format('H:i'),
            'cab_end_date'               => $this->end_date->format('Y-m-d'),
            'cab_end_time'               => $this->end_time->format('H:i'),
            'cab_night_charges'          => $this->night_charges,
            'cab_driver_allowance'       => $this->driver_allowance,
            'cab_parking'                => $this->parking,
            'cab_carrier'                => $this->carrier,
            'cab_extra_per_km'           => getPrice($this->extra_per_km ?? 0),
            'cab_distance'               => $this->distance ?? 0,
            'cab_terms_and_conditions'   => $this->terms_and_conditions,
            'cab_cancellation'           => $this->cancellation,
            'payment_subtotal'           => getPrice($this->subtotal ?? 0),
            'payment_gst_charge'         => $this->gst_charge,
            'payment_gst_amount'         => getPrice($this->gst_amount ?? 0),
            'payment_company_name'       => $this->company_name,
            'payment_company_gst_number' => $this->company_gst_number,
            'payment_discount_code'      => $this->discount_code,
            'payment_coupon_discount'    => getPrice($this->coupon_discount ?? 0),
            'payment_total'              => getPrice($this->total - $this->commission),
            'payment_paid_amount'        => getPrice($this->paid_amount ?? 0),
            'payment_due_amount'         => getPrice($this->due_amount ?? 0),
            'payment_payment_mode'       => getPrice($this->payment_mode),
            'payment_commission'         => getPrice($this->commission ?? 0),
            'commission'                 => $this->commission ?? 0,
            'payment_partner_total'      => getPrice($this->total),
            'note'                       => $note,
            'is_profile_hide'            => $this->is_profile_hide,
            'is_best_quote'              => $this->is_best_quote,
            'trip_started_at'            => $this->trip_started_at ? $this->trip_started_at->format('M d, Y @h:i A') : null,
            'trip_ended_at'              => $this->trip_ended_at ? $this->trip_ended_at->format('M d, Y @h:i A') : null,
            'complete'                   => $this->can_complete,
            'cancel'                     => $this->can_cancel,
            'complete_in_minutes'        => 120,
            'product'                    => $this->product ? new ProductResource($this->product) : null,
            'user'                       => $this->user ? new UserResource($this->user) : null,
            'creator'                    => $this->creator ? new UserResource($this->creator) : null,
            'partner'                    => $this->partner ? new UserResource($this->partner) : null,
            'driver'                     => $this->driver ? new UserResource($this->driver) : null,
            'partner_product'            => $this->partnerProduct ? new ProductResource($this->partnerProduct) : null,
            'review'                     => $this->review ? new OrderReviewResource($this->review) : null,

            'share'                      => $share,
            'posted_from'                => $this->posted_from,
            'status'                     => $this->status,
            'created_date'               => $this->created_at->format('M d, Y'),
            'created_time'               => $this->created_at->format('h:i A'),
            'updated_date'               => $this->updated_at->format('M d, Y'),
            'updated_time'               => $this->updated_at->format('h:i A'),

            // 'cab_id'                     => $product->id,
            // 'cab_name'                   => $product->name,
            // 'cab_image'                  => $product->getImage('images', 'x400'),
            // 'cab_total_seats'            => $this->total_seats,
            // 'user_id'                    => $user->id,
            // 'user_name'                  => $user->name,
            // 'user_email'                 => $user->email,
            // 'user_phone_code'            => $user->phone_code,
            // 'user_phone'                 => $user->phone,
            // 'user_latitude'              => $user->latitude,
            // 'user_longitude'             => $user->longitude,
            // 'user_current_location'      => $user->current_location,
            // 'user_image'                 => @$user ? $user->getImage('image', 'x400') : '',
            // 'creator_id'                 => $creator->id,
            // 'creator_name'               => $creator->name,
            // 'creator_email'              => $creator->email,
            // 'creator_phone_code'         => $creator->phone_code,
            // 'creator_phone'              => $creator->phone,
            // 'creator_latitude'           => $creator->latitude,
            // 'creator_longitude'          => $creator->longitude,
            // 'creator_current_location'   => $creator->current_location,
            // 'creator_image'              => @$creator ? $creator->getImage('image', 'x400') : '',
            // 'partner_id'                 => @$partner->id,
            // 'partner_name'               => @$partner->name,
            // 'partner_email'              => @$partner->email,
            // 'partner_phone_code'         => @$partner->phone_code,
            // 'partner_phone'              => @$partner->phone,
            // 'partner_latitude'           => @$partner->latitude,
            // 'partner_longitude'          => @$partner->longitude,
            // 'partner_current_location'   => @$partner->current_location,
            // 'partner_image'              => @$partner ? $partner->getImage('image', 'x400') : '',
            // 'driver_id'                  => @$driver->id,
            // 'driver_name'                => @$driver->name,
            // 'driver_email'               => @$driver->email,
            // 'driver_phone_code'          => @$driver->phone_code,
            // 'driver_phone'               => @$driver->phone,
            // 'driver_latitude'            => @$driver->latitude,
            // 'driver_longitude'           => @$driver->longitude,
            // 'driver_current_location'    => @$driver->current_location,
            // 'driver_image'               => @$driver ? $driver->getImage('image', 'x400') : '',
            // 'partner_cab_id'             => @$partnerProduct->id,
            // 'partner_cab_name'           => @$partnerProduct->name,
            // 'partner_cab_image'          => @$partnerProduct ? $partnerProduct->getImage('images', 'x400') : '',
            // 'partner_cab_vehicle_no'     => @$partnerProduct->vehicle_no,
        ];
    }
}
