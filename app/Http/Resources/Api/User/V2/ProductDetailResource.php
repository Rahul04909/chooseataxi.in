<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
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
            'total_seats' => $this->total_seats,
            'brand' => $this->brand_name,
            'tag' => $this->tag_name,
            'mrp' => 0,
            'price' => 0,
            'extra_per_km' => $this->compare_at_price,
            'night_charges' => 'INCLUDED',
            'allowance_charges' => 'INCLUDED',
            'toll_charges' => 'INCLUDED',
            'tax_charges' => 'INCLUDED',
            'parking' => "EXCLUDED",
            'image' => $this->getFirstMediaUrl('images')
        ];
    }
}