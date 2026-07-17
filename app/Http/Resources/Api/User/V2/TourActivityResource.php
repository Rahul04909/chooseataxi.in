<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class TourActivityResource extends JsonResource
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
            'hotel_name' => $this->hotel_name,
            'room_type' => $this->room_type,
            'meal_plan' => $this->meal_plan,
            'description' => $this->description,
            'image' => $this->getFirstMediaUrl('images')
        ];
    }
}