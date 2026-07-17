<?php
namespace App\Http\Resources\Api\Partner\V2;

use Carbon\Carbon;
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
        $order = $this->order;

        return [
            'message_id'   => $this->message_id, // UUID from NestJS
            'message'      => $this->message,
            'custom_data'  => $this->custom_data,
            'creator_id'   => $order->creator_id,
            'order_number' => $order->order_no,
            'sender_id'    => $this->sender_id,
            'sender_name'  => (
                $order &&
                $order->creator_id === $this->sender_id &&
                (bool) $order->is_profile_hide
            )
                ? 'xxxxxxxxx'
                : $this->sender_name,

            // Flutter expects `user_id` as recipient
            'user_id'      => $this->recipient_id,
            'booking_id'   => $this->order_id,

            'type'         => $this->type ?? 'text',
            'timestamp'    => $this->formatChatTime($this->created_at),

            // Status flags (safe boolean casting)
            'is_sent'      => (bool) ($this->is_sent ?? false),
            'is_delivered' => (bool) ($this->is_delivered ?? false),
            'is_read'      => (bool) ($this->is_read ?? false),
        ];

    }

    private function formatChatTime($time)
    {
        $carbon = Carbon::parse($time);

        if ($carbon->isToday()) {
            return $carbon->format('h:i A'); // "02:15 PM"
        } elseif ($carbon->isYesterday()) {
            return 'Yesterday';
        } elseif ($carbon->greaterThan(Carbon::now()->subDays(7))) {
            return $carbon->format('l'); // "Monday"
        } else {
            return $carbon->format('d M'); // "16 Aug"
        }
    }
}
