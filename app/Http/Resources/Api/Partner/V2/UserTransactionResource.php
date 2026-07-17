<?php

namespace App\Http\Resources\Api\Partner\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class UserTransactionResource extends JsonResource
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
            'id' => 'Transaction ID: #' . $this->id,
            'name' => $this->name,
            'amount' => getPrice($this->amount),
            'status' => $this->status,
            'description' => $this->description,
            'order_no' => $this->order_no,
            'description' => $this->description,
            'created_time' => $this->created_at->format('h:i A'),
            'created_date' => $this->created_at->format('M d, Y'),
        ];
    }
}