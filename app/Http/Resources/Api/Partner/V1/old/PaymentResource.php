<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'payment_order_id' => $this->payment_order_id,
            'amount' => $this->amount,
            'status' => $this->status,
            'payment_mode' => $this->payment_mode,
            'created_date' => Carbon::parse($this->created_at)->format('M d, Y'),
            'created_time' => Carbon::parse($this->created_at)->format('h:i A'),
            'updated_date' => Carbon::parse($this->updated_at)->format('M d, Y'),
            'updated_time' => Carbon::parse($this->updated_at)->format('h:i A'),
        ];
    }
}
