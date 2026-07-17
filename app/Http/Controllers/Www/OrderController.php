<?php
namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Plan;
use App\Models\Product;
use App\Models\User;
use App\Models\UserPayment;
use App\Models\UserPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Session;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Order');

        $orders = Order::query();

        if ($request->search) {
            $orders->where(DB::raw("CONCAT(name)"), 'like', '%' . trim($request->search) . '%');
        }

        $data['orders'] = $orders->where('status', '!=', 'Abandoned Cart')->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.orders.pagination', $data)->render();
        } else {
            return view('www.orders.index', $data);
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'payment'    => 'required|in:1,2,3,4',
            'id'         => 'required|numeric',
            'pid'        => 'nullable|numeric',
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|numeric',
            'phone_code' => 'required|numeric',
            'phone'      => 'required|numeric',
            'pickup'     => 'required|string',
            'start_date' => 'required|string',
            'start_time' => 'required|string',
            'end_date'   => 'required|string',
            'end_time'   => 'required|string',
        ];

        if (in_array($request->trip, [1, 2, 4])) {
            $rules['drop'] = 'required|string';
        }

        if ($request->trip == 3) {
            $rules['city_id']    = 'required|numeric|string';
            $rules['package_id'] = 'required|numeric|string';
        }

        $request->validate($rules);

        try {

            $conditions                = [];
            $conditions['collections'] = [$request->trip];
            if ($request->trip == 3) {
                $conditions['packages'] = [$request->package_id];
            }

            if ($request->pid) {
                $conditions['packages'] = [$request->pid];
            }

            $conditions['order_by'] = 1;
            $products               = Product::getListingQuery($request, $conditions)->where('products.id', $request->id)->get();

            if (! $products->count()) {
                return $this->error('Sorry! Something went wrong');
            }

            $cabsFareData = getCabsFareData($request, $products);
            $inputs       = $cabsFareData['inputs'];
            $product      = $cabsFareData['cabs']->first();

            switch ($request->payment) {
                case 1:
                    $paymentMode      = "Online";
                    $paymentConfirmed = "Paid 10%";
                    $status           = "Booking Pending";
                    break;
                case 2:
                    $paymentMode      = "Online";
                    $paymentConfirmed = "Paid 100%";
                    $status           = "Booking Pending";
                    break;

                default:
                    $request->booking_url = null;
                    $paymentMode          = "Offline";
                    $paymentConfirmed     = "Pay Later";
                    $status               = "Booking Confirmed";
                    break;
            }

            $user = getUser($request);

            $order = Order::create([
                'order_no'             => getOrderNo(),
                'invoice_no'           => getInvoiceNo(),
                'booking_url'          => $request->booking_url,
                'name'                 => $request->name,
                'email'                => $request->email,
                'phone_code'           => $request->phone_code,
                'phone'                => $request->phone,
                'type'                 => $inputs->type,
                'pickup'               => $inputs->pickup,
                'plat'                 => $inputs->plat,
                'plng'                 => $inputs->plng,
                'drop'                 => (object) @$inputs->drop,
                'start_date'           => $inputs->start_date,
                'start_time'           => $inputs->start_time,
                'end_date'             => $inputs->end_date,
                'end_time'             => $inputs->end_time,
                'total_days'           => $inputs->days,
                'source_url'           => $inputs->source_url,
                'package'              => @$inputs->package,
                'city'                 => @$inputs->city,
                'product_name'         => $product->name,
                'terms_and_conditions' => $product->description,
                'toll'                 => $product->toll,
                'tax'                  => $product->tax,
                'driver_allowance'     => $product->driver_allowance,
                'night_charges'        => $product->night_charges,
                'parking'              => $product->parking,
                'extra_per_km'         => $product->extra_per_km,
                'distance'             => $product->distance,
                'subtotal'             => $product->mrp,
                'total'                => $product->price,
                'commission'           => round($product->price * 25 / 100),
                'paid_amount'          => 0,
                'due_amount'           => $product->price,
                'total_seats'          => $product->total_seats,
                'cancellation'         => $product->cancellation,
                'image'                => $product->image,
                'user_id'              => $user->id,
                'creator_id'           => 1,
                'product_id'           => $product->id,
                'city_id'              => @$inputs->city_id,
                'package_id'           => @$inputs->package_id,
                'status'               => $status,
                'show_in_app'          => User::where('id', 1)->first()->show_in_app,
                'payment_mode'         => $paymentMode,
                'payment_confirmed'    => $paymentConfirmed,
            ]);

            $order->customer_billing = (object) [
                'payment_mode'    => $order->payment_mode,
                'subtotal'        => $order->subtotal,
                'gst_charge'      => $order->gst_charge,
                'gst_amount'      => $order->gst_amount,
                'discount'        => $order->discount,
                'coupon_discount' => $order->coupon_discount,
                'total'           => $order->total,
                'paid_amount'     => $order->paid_amount,
                'due_amount'      => $order->due_amount,
            ];

            if ($order->payment_mode == "Offline") {
                $order->save();
                // sendOtpSMS($user);
                // Mail::to($order->email)->send(new BookingConfirmedMail($order));

                $data['status'] = $order->status;

                $data['url'] = route('www.orders.placed', $order->order_no);

                Auth::login($user);

                return $this->success($data, "Thank you for booking, Our team will contact you soon...");

            } else {

                $api = new Api(config('razorpay.id'), config('razorpay.secret'));

                $displayCurrency = 'INR';

                if ($order->payment_confirmed == "Paid 10%") {
                    $payableAmount = round($order->total * 10 / 100);
                } else {
                    $payableAmount = $order->total;
                }

                // if (config('app.env') == 'local' || $user->id  == 1) {
                //     $payableAmount = 1;
                // }

                $orderData = [
                    'receipt'         => ((string) (microtime(true) * 1000)),
                    'amount'          => $payableAmount * 100,
                    'currency'        => 'INR',
                    'payment_capture' => 1,
                ];
                $order->payment_order_id = $api->order->create($orderData)['id'];
                $order->save();

                $displayAmount = $orderData['amount'];

                if ($displayCurrency !== 'INR') {
                    $url           = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
                    $exchange      = json_decode(file_get_contents($url), true);
                    $displayAmount = $exchange['rates'][$displayCurrency] * $orderData['amount'] / 100;
                }

                $payload = [
                    "key"         => config('razorpay.id'),
                    "amount"      => $orderData['amount'],
                    "name"        => config('app.name'),
                    "description" => config('app.tag_line'),
                    "image"       => config('company.app.favicon'),
                    "prefill"     => [
                        "name"    => $user->name,
                        "email"   => $user->email,
                        "contact" => $user->phone,
                    ],
                    "notes"       => [
                        "address"           => $order->pickup,
                        "merchant_order_id" => $order->id,
                    ],
                    "theme"       => [
                        "color"         => "#06a336",
                        "image_padding" => false,
                    ],
                    "order_id"    => $order->payment_order_id,
                ];

                if ($displayCurrency !== 'INR') {
                    $payload['display_currency'] = $displayCurrency;
                    $payload['display_amount']   = $displayAmount;
                }
                $data['payload'] = $payload;
                $message         = "Please wait, Opening payment window.";
                return $this->success($data, "Thank you for booking, Our team will contact you soon...");

            }
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function responseRazorPay(Request $request)
    {
        if (! empty($_POST['razorpay_payment_id']) && ! empty($_POST['razorpay_signature'])) {

            $api = new Api(config('razorpay.id'), config('razorpay.secret'));

            $payment = $api->payment->fetch($_POST['razorpay_payment_id']);

            try {
                $attributes = [
                    'razorpay_order_id'   => $payment->order_id,
                    'razorpay_payment_id' => $_POST['razorpay_payment_id'],
                    'razorpay_signature'  => $_POST['razorpay_signature'],
                ];

                $api->utility->verifyPaymentSignature($attributes);
            } catch (SignatureVerificationError $e) {
                return $this->error('Razorpay Error : ' . $e->getMessage());
            }

            if (! $payment) {
                return $this->error('Sorry! Payment not found.');
            }

            $order = Order::where(['payment_order_id' => $payment->order_id, 'status' => "Booking Pending", 'payment_mode' => "Online"])->first();

            if (! $order) {
                return $this->error('Sorry! Order not found.');
            }

            $payment = OrderPayment::create([
                'payment_id'       => $payment->id,
                'user_id'          => $order->user_id,
                'payment_order_id' => $payment->order_id,
                'order_id'         => $order->id,
                'amount'           => $payment->amount / 100,
                'status'           => $payment->status == "captured" ? "Captured" : "Failed",
                'payment_mode'     => $payment->method,
                'description'      => $payment->error_description,
                'response'         => json_encode($payment),
                'system_data'      => json_encode($_SERVER),
                'type'             => 'Booking',
            ]);

            if ($payment->status == "Captured") {
                $order->customer_billing = (object) [
                    'payment_mode'    => $order->payment_mode,
                    'subtotal'        => $order->subtotal,
                    'gst_charge'      => $order->gst_charge,
                    'gst_amount'      => $order->gst_amount,
                    'discount'        => $order->discount,
                    'coupon_discount' => $order->coupon_discount,
                    'total'           => $order->total,
                    'paid_amount'     => $order->paid_amount,
                    'due_amount'      => $order->due_amount,
                ];
                $order->paid_amount = $payment->amount;
                $order->due_amount  = $order->total - $payment->amount;
                $order->status      = 'Booking Confirmed';
                $order->booking_url = null;
                $order->save();
                \App\Models\GoogleNotificationToken::bookingConfirmed($order);
            } else {
                Session::flash('payment', 'Your payment failed, You can try again.');
                return redirect($order->booking_url);
            }

            if (! auth()->check()) {
                Auth::login($order->user);
            }

            return redirect(route('www.orders.placed', $order->order_no));

        } else {
            return $this->error('Sorry! Something went wrong.');
        }
    }

    public function webhookRazorPay(Request $request)
    {
        if (! empty($_POST['razorpay_payment_id']) && ! empty($_POST['razorpay_signature'])) {

            $api = new Api(config('razorpay.id'), config('razorpay.secret'));

            $payment = $api->payment->fetch($_POST['razorpay_payment_id']);

            try {
                $attributes = [
                    'razorpay_order_id'   => $payment->order_id,
                    'razorpay_payment_id' => $_POST['razorpay_payment_id'],
                    'razorpay_signature'  => $_POST['razorpay_signature'],
                ];

                $api->utility->verifyPaymentSignature($attributes);
            } catch (SignatureVerificationError $e) {
                return $this->error('Razorpay Error : ' . $e->getMessage());
            }

            if (! $payment) {
                return $this->error('Sorry! Payment not found.');
            }

            $order = Order::where(['payment_order_id' => $payment->order_id, 'status' => "Booking Pending", 'payment_mode' => "Online"])->first();

            $inputs = [
                'payment_id'       => $payment->id,
                'payment_order_id' => $payment->order_id,
                'amount'           => $payment->amount / 100,
                'status'           => $payment->status == "captured" ? "Captured" : "Failed",
                'payment_mode'     => $payment->method,
                'description'      => $payment->error_description,
                'response'         => json_encode($payment),
                'system_data'      => json_encode($_SERVER),
                'type'             => 'Booking',
            ];

            if ($order) {
                $inputs['order_id'] = $order->id;
                $inputs['user_id']  = $order->user_id;
                $payment            = OrderPayment::create($inputs);

                if ($payment->status == "Captured") {
                    $order->paid_amount = $payment->amount;
                    $order->due_amount  = $order->total - $payment->amount;
                    $order->status      = 'Booking Confirmed';
                    $order->booking_url = null;
                    $order->save();
                }
            } else {
                $userPayment = UserPayment::where(['payment_order_id' => $payment->order_id, 'status' => 'Pending'])->first();

                if (! $userPayment) {
                    return $this->error('Already Added! Your money added to your wallet.');
                }

                $inputs['user_id'] = $userPayment->user_id;
                $inputs['type']    = $userPayment->type;

                $payment = OrderPayment::create($inputs);

                if ($payment->status == "Captured") {
                    if ($userPayment->type == "Wallet") {
                        $oldWallet    = $user->wallet;
                        $user->wallet = $user->wallet + $payment->amount;
                        $user->save();

                        $payment->description = "New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . $oldWallet;
                        $payment->save();
                    } elseif ($userPayment->type == "Subscription") {
                        $user->subscribed_at = Carbon::now()->addDays($userPayment->days);
                        $user->save();
                        $plan = Plan::where('days', $userPayment->days)->first();
                        if ($plan) {
                            $inputs = [
                                'user_id'    => $user->id,
                                'name'       => $plan->name,
                                'tag_line'   => $plan->tag_line,
                                'amount'     => $plan->amount,
                                'days'       => $plan->days,
                                'started_at' => now(),
                                'expired_at' => $user->subscribed_at,
                            ];
                            $userPlan = UserPlan::where('user_id', $user->id)->first();
                            if ($userPlan) {
                                $userPlan->update($inputs);
                            } else {
                                UserPlan::create($inputs);
                            }
                        }
                    }
                }

                $userPayment->delete();
            }

        } else {
            return $this->error('Sorry! Something went wrong.');
        }
    }

    public function placed($orderNo)
    {
        $order = Order::where(['order_no' => $orderNo, 'user_id' => auth()->id()])->first();
        if (empty($order)) {
            abort(404);
        }
        $data['order'] = $order;

        return view('www.orders.placed', $data);
    }

    public function show($orderNo)
    {
        $order = Order::where(['order_no' => $orderNo, 'user_id' => auth()->id()])->first();
        if (empty($order)) {
            abort(404);
        }
        $data['order'] = $order;

        return view('www.orders.show', $data);
    }
}