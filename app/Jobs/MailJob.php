<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use Mail;
use App\Mail\OrderMail;

class MailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $orders = Order::whereNull('mail_sent')->whereHas('user')->whereIn('status', ['Booking Confirmed','Booking Cancelled'])->orderBy('id', 'desc')->get();
        if($orders->count()) {
            foreach ($orders as $order) {
                if($order->email) {
                    Mail::to($order->email)->send(new OrderMail($order));
                    $order->mail_sent = 1;
                    $order->save();
                }
            }
        }
    }
}