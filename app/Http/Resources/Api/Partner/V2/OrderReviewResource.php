<?php
namespace App\Http\Resources\Api\Partner\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderReviewResource extends JsonResource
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
            'name'    => @$this->user->name ?? "N/A",
            'image'   => @$this->user ? @$this->user->getImage('image', 'x200') : null,
            'rating'  => $this->rating,
            'comment' => $this->comment,
            'date'    => $this->created_at->format('M d, Y @ h:i A'),
        ];
    }
}