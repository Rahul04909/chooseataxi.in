<?php

namespace App\Http\Resources\Api\Partner\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BankAccountResource extends JsonResource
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
            'customer_name' => $this->customer_name,
            'bank_name' => $this->bank_name,
            'account_no' => $this->account_no,
            'ifsc_code' => $this->ifsc_code,
            'branch_name' => $this->branch_name,
            'bank_account_status' => $this->bank_account_status,
            'upi_id' => $this->upi_id,
            'upi_status' => $this->upi_status,
            'created_time' => $this->created_at->format('h:i A'),
            'created_date' => $this->created_at->format('M d, Y'),
            'updated_time' => $this->updated_at->format('h:i A'),
            'updated_date' => $this->updated_at->format('M d, Y'),
        ];
    }
}
