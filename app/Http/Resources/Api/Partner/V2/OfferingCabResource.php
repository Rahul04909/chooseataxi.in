<?php

namespace App\Http\Resources\Api\Partner\V2;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class OfferingCabResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if ($this->product) {
            return [
                'id' => $this->id,
                'name' => $this->product->name,
                'brand' => $this->product->brandId->count() ? ($this->product->brandId[0]->brand ? $this->product->brandId[0]->brand->name : null) : null,
                'tag' => $this->product->tagId->count() ? ($this->product->tagId[0]->tag ? $this->product->tagId[0]->tag->name : null) : null,
                'user_id' => $this->user_id,
                'product_id' => $this->product_id,
                'driver_id' => $this->driver_id,
                'pickup' => $this->pickup,
                'drop' => $this->drop,
                'amount' => $this->amount,
                'extra_price_per_km' => $this->extra_price_per_km,
                'total_distance' => $this->total_distance,
                'start_date' => $this->start_date,
                'start_time' => $this->start_time,
                'end_date' => $this->end_date,
                'end_time' => $this->end_time,
                'toll' => $this->toll,
                'tax' => $this->product->tax,
                'parking' => $this->parking,
                'note' => $this->note,
                'image' => $this->product->image,
            ];
        }
    }
}