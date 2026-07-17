<?php
namespace App\Http\Resources\Api\Partner\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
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
            'id'                       => $this->id,
            'name'                     => $this->name,
            'app_minimum_fare'         => $this->app_minimum_fare ?? 0,
            'app_minimum_km'           => $this->app_minimum_km ?? 0,
            'app_compare_price_per_km' => $this->app_compare_price_per_km ?? 0,
            'app_price_per_km'         => $this->app_price_per_km ?? 0,
            'app_extra_per_km'         => $this->app_extra_per_km ?? 0,
            'total_seats'              => $this->total_seats ?? 4,
            'type'                     => $this->type,
            'image'                    => $this->getImage('images', 'x200'),
        ];
    }
}