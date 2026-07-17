<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Image;
use Illuminate\Support\Facades\File;

class OrderPlacedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $order;
    public $invoice;

    public function __construct($order, $invoice)
    {
        $this->order = $order;
        $this->invoice = $invoice;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Thank You For Booking  | '.env('APP_NAME'))
                    ->view('emails.order-placed')
                    ->attachData($this->invoice, $this->order->order_no."-invoice.pdf");
    }
}
