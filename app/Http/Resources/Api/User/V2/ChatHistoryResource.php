<?php
namespace App\Http\Resources\Api\User\V2;

use Illuminate\Http\Resources\Json\JsonResource;

class ChatHistoryResource extends JsonResource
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
            'message_id'   => $this->message_id, // UUID from NestJS
            'message'      => $this->message,
            'sender_id'    => (string) $this->sender_id,
            'sender_name'  => optional($this->sender)->name ?? null, // eager load sender if needed
            'user_id'      => (string) $this->recipient_id,          // Flutter expects 'user_id' for recipient
            'booking_id'   => (string) $this->order_id,
            'type'         => $this->type ?? 'text',
            'timestamp'    => $this->formatChatTime($this->created_at),

            // Status flags
            'is_sent'      => (bool) $this->is_sent,
            'is_delivered' => (bool) $this->is_delivered,
            'is_read'      => (bool) $this->is_read,
        ];
    }
}
