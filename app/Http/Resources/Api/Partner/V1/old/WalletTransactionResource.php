<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class WalletTransactionResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'created_date' => Carbon::parse($this->created_at)->format('M d, Y'),
            'created_time' => Carbon::parse($this->created_at)->format('h:i A'),
            'updated_date' => Carbon::parse($this->updated_at)->format('M d, Y'),
            'updated_time' => Carbon::parse($this->updated_at)->format('h:i A'),
            'order_no' => $this->order ? $this->order->order_no : null,
        ];
    }
}
