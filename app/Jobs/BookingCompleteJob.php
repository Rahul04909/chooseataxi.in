<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderPayment;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BookingCompleteJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        try {
            $orders = Order::where('status', 'Booking Accepted')->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->get();
            if ($orders->count()) {
                foreach ($orders as $order) {

                    $creator = User::where('id', $order->creator_id)->first();

                    if ($creator) {
                        $serviceCharge = config('company.booking_service_charge');

                        $oldWallet = $creator->wallet;
                        $creator->wallet = $creator->wallet + $order->commission - $serviceCharge;
                        $creator->save();

                        OrderPayment::create([
                            'payment_id' => getPaymentId(),
                            'user_id' => $creator->id,
                            'payment_order_id' => getOrderId(),
                            'amount' => $order->total,
                            'status' => "Processed",
                            'description' => "Booking completed by " . config('app.name') . "<br>New Wallet Amount: <b>" . ($creator->wallet) . "</b><br>Old Wallet Amount: <b>" . ($oldWallet) . "</b>",
                            'payment_mode' => 'Partner App',
                            'system_data' => json_encode($_SERVER),
                            'type' => 'Wallet',
                        ]);

                        OrderHistory::create([
                            'order_id' => $order->id,
                            'message' => 'Booking completed by ' . config('app.name') . '  Phone no:  <a href="tel:8058602516">8058602516</a>',
                        ]);
                    }

                    $order->status = 'Booking Completed';
                    $order->rewards = 1;
                    $order->save();

                }
            }
        } catch (ClientException $e) {
            echo Psr7\Message::toString($e->getResponse());
        }

    }
}
