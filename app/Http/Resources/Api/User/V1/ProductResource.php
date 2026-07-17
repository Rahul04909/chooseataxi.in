<?php

namespace App\Http\Resources\Api\User\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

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
            'id' => $this->id,
            'name' => $this->name,
            'front_image' => $this->front_image,
            'tag_line' => $this->tag_line,
            'total_seats' => $this->total_seats,
            'brand' => $this->brandId->count() ? ($this->brandId[0]->brand ? $this->brandId[0]->brand->name : null) : null,
            'tag' => $this->tagId->count() ? ($this->tagId[0]->tag ? $this->tagId[0]->tag->name : null) : null,
        ];
    }
}
