<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\User\V2\ActivityResource;

class TourPackageResource extends JsonResource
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
            'tag_line' => $this->tag_line,
            'total_days' => $this->total_days,
            'total_kms' => $this->total_kms,
            'mrp' => $this->rate->compare_at_price,
            'price' => $this->rate->price,
            'image' => $this->getFirstMediaUrl('images')
        ];
    }
}