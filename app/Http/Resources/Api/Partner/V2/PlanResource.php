<?php

namespace App\Http\Resources\Api\Partner\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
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
            'name' => $this->name,
            'tag_line' => $this->tag_line,
            'amount' => $this->amount,
            'currency_amount' => getPrice($this->amount),
            'days' => $this->days,
            'started_date' => $this->started_at->format('M d, Y'),
            'started_time' => $this->started_at->format('h:i A'),
            'expired_date' => $this->expired_at->format('M d, Y'),
            'expired_time' => $this->expired_at->format('h:i A'),
        ];
    }
}
