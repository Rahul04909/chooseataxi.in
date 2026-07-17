<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class OfferCabResource extends JsonResource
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
            'vehicle_no' => $this->vehicle_no,
            'status' => $this->status,
            'total_seats' => $this->total_seats,
            'brand_id' => $this->brand_id,
            'model' => @$this->model->name,
            'types' => implode(', ', $this->types->pluck('name')->toArray()),
            'image' => $this->getImage('images', 'x200'),
        ];
    }
}
