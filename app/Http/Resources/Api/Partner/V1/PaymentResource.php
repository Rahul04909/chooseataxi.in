<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'payment_id' => 'ID: #' . $this->payment_id,
            'payment_order_id' => $this->payment_order_id,
            'amount' => getPrice($this->amount),
            'type' => $this->amount ? '+' : '-',
            'payment_mode' => $this->payment_mode ?? "",
            'description' => $this->description ?? "",
            'status' => $this->status,
            'created_time' => $this->created_at->format('h:i A'),
            'created_date' => $this->created_at->format('M d, Y'),
        ];
    }
}
