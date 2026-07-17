<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'wallet' => round($this->wallet ?? 0),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'current_location' => $this->current_location,
            'driving_license_number' => $this->driving_license_number,
            'aadhar_card_number' => $this->aadhar_card_number,
            'locked' => $this->locked,
            'image' => $this->getImage('image', 'x200'),
            'aadhar_card_image' => $this->getImage('aadhar_card_image', 'x200'),
            'aadhar_card_image2' => $this->getImage('aadhar_card_image2', 'x200'),
            'driving_license_image' => $this->getImage('driving_license_image', 'x200'),
        ];
    }
}
