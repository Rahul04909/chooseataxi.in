<?php
namespace App\Http\Resources\Api\Partner\V2;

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
            'id'                    => $this->id,
            'name'                  => $this->name,
            'vehicle_no'            => $this->vehicle_no ?? '',
            'total_seats'           => (int) $this->total_seats ?? 0,
            'type'                  => $this->type ?? '',
            'insurance_expiry_date' => $this->insurance_expiry_date ?? '',
            'front_image'           => $this->booking == "Yes" ? $this->getImage('front_image', 'x600') : $this->getImage('images', 'x600'),
            'back_image'            => $this->getImage('back_image', 'x600'),
            'permit_image'          => $this->getImage('permit_image', 'x600'),
            'insurance_image'       => $this->getImage('insurance_image', 'x600'),
            'status'                => $this->status,
        ];
    }
}
