<?php

namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class CollectionResource extends JsonResource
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
            'cabs' => "10+ Cabs",
            'image' => $this->getFirstMediaUrl('image')
        ];
    }
}