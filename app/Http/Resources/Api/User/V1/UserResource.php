<?php

namespace App\Http\Resources\Api\User\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class UserResource extends JsonResource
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
            'first_name' => $this->first_name,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'latitude'=> $this->latitude,
            'longitude'=> $this->longitude,
            'current_location'=> $this->current_location,
            'image' => $this->image,
        ];
    }
}
