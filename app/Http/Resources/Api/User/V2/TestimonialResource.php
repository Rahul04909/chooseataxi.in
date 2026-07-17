<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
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
            'ratings' => $this->ratings,
            'description' => $this->description,
            'image' => $this->getFirstMediaUrl('image')
        ];
    }
}