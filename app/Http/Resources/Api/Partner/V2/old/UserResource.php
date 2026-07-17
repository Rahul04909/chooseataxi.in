<?php

namespace App\Http\Resources\Api\Partner\V1;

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
            'wallet' => $this->wallet,
            'latitude'=> $this->latitude,
            'longitude'=> $this->longitude,
            'current_location'=> $this->current_location,
            'driving_license_number'=> $this->driving_license_number,
            'pan_card_number'=> $this->pan_card_number,
            'aadhar_card_number' => $this->aadhar_card_number,
            'profile' => $this->profile,
            'image' => $this->image,
            'aadhar_card_image' => $this->aadhar_card_image,
            'aadhar_card_image2' => $this->aadhar_card_image2,
            'pan_card_image' => $this->pan_card_image,
            'driving_license_image' => $this->driving_license_image,
        ];
    }
}
