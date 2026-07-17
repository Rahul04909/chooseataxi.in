<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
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
            // 'reviews' => [
            //     [
            //         'label' => 'Anil Singh',
            //         'value' => '"Best affordable. Good customer service."',
            //     ],
            //     [
            //         'label' => 'Maya Gupta',
            //         'value' => '"Get your driver just after booking."',
            //     ],
            //     [
            //         'label' => 'Jyoti Sharma',
            //         'value' => '"Hire private car for your trip at your fingertips. No waiting charge, night charge, driver charge etc."',
            //     ],
            //     [
            //         'label' => 'Amit Kumar',
            //         'value' => '"Recommends for Round, local and outstation trips."',
            //     ],
            // ],
            'image' => $this->getFirstMediaUrl('desktop_image')
        ];
    }
}