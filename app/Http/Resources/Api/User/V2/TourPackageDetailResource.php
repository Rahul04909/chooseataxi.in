<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\User\V2\ActivityResource;

class TourPackageDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $cabs = [];
        foreach ($this->rates as $rate) {
            if($rate->product) {
                $cabs[] = [
                    'id' => $rate->product->id,
                    'name' => $rate->product->name,
                    'tag_line' => $rate->product->tag_line,
                    'total_seats' => $rate->product->total_seats,
                    'brand' => $rate->product->brandId->count() ? ($rate->product->brandId[0]->brand ? $rate->product->brandId[0]->brand->name : null) : null,
                    'tag' => $rate->product->tagId->count() ? ($rate->product->tagId[0]->tag ? $rate->product->tagId[0]->tag->name : null) : null,
                    'mrp' => $rate->compare_at_price,
                    'price' => $rate->price,
                    'extra_per_km' => $rate->product->compare_at_price,
                    'night_charges' => 'INCLUDED',
                    'allowance_charges' => 'INCLUDED',
                    'toll_charges' => 'INCLUDED',
                    'tax_charges' => 'INCLUDED',
                    'parking' => "EXCLUDED",
                    'image' => $this->getFirstMediaUrl('images')
                ];
            }

        }
        return [
            'id' => $this->id,
            'name' => $this->name,
            'tag_line' => $this->tag_line,
            'description' => $this->description,
            'total_flights' => 0,
            'total_hotels' => $this->total_hotels ?? 0,
            'total_cabs' => $this->total_cabs,
            'total_days' => $this->total_days,
            'total_kms' => $this->total_kms,
            'total_hotels' => $this->total_hotels,
            'mrp' => $this->rate->compare_at_price,
            'price' => $this->rate->price,
            'activities' => TourActivityResource::collection($this->activities->count() ? $this->activities : []),
            'cabs' => $cabs,
            'image' => $this->getFirstMediaUrl('images')
        ];
    }
}