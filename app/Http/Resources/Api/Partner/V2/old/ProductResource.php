<?php

namespace App\Http\Resources\Api\Partner\V1;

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
            'tag_line' => $this->tag_line,
            'status' => $this->status,
            'total_seats' => $this->total_seats,
            'brand_id' => $this->brandId->count() ? $this->brandId[0]->brand_id : null,
            'brand' => $this->brandId->count() ? ($this->brandId[0]->brand ? $this->brandId[0]->brand->name : null) : null,
            'tag_id' => $this->tagId->count() ? $this->tagId[0]->tag_id : null,
            'tag' => $this->tagId->count() ? ($this->tagId[0]->tag ? $this->tagId[0]->tag->name : null) : null,
            'front_image' => $this->front_image,
            'back_image' => $this->back_image,
            'created_date' => Carbon::parse($this->created_at)->format('M d, Y'),
            'created_time' => Carbon::parse($this->created_at)->format('h:i A'),
            'updated_date' => Carbon::parse($this->updated_at)->format('M d, Y'),
            'updated_time' => Carbon::parse($this->updated_at)->format('h:i A'),
        ];
    }
}
