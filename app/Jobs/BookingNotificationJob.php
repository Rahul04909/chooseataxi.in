<?php
namespace App\Jobs;

use App\Models\GoogleNotificationToken;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BookingNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $order;

    /**
     * Create a new job instance.
     */
    public function __construct($order = null)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->order) {
            GoogleNotificationToken::order($this->order);
            $this->order->firebase_notification = 1;
            $this->order->save();
        } else {
            $orders = Order::whereNull('firebase_notification')->whereIn('type', ['One Way Trip', 'Round Trip', 'Local / Rental Trip', 'Airport Transfer'])->where(['status' => 'Booking Confirmed', 'show_in_app' => 'Yes'])->get();

            if ($orders->count()) {
                foreach ($orders as $order) {
                    GoogleNotificationToken::order($order);
                    $order->firebase_notification = 1;
                    $order->save();
                }
            }
        }

    }
}