<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'front_image' => $this->booking == "Yes"?$this->getImage('front_image', 'x200'):$this->getImage('images', 'x200'),
            'back_image' => $this->getImage('back_image', 'x200'),
        ];
    }
}