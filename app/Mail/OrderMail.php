<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        switch ($this->order->status) {
            case 'Booking Confirmed':
                $subject = "Booking Confirmed | " . config('app.name');
                break;
            case 'Booking Cancelled':
                $subject = "Booking Cancelled | " . config('app.name');
                break;
            default:
                $subject = $this->order->status . " | " . config('app.name');
                break;
        }
        return $this->subject($subject) ->view('emails.order');
    }
}