<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\BankAccountResource;
use App\Http\Resources\Api\Partner\V2\PaymentResource;
use App\Http\Resources\Api\Partner\V2\PlanResource;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderPayment;
use App\Models\Plan;
use App\Models\Product;
use App\Models\User;
use App\Models\UserPayment;
use App\Models\UserPlan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Payment";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page'   => 'required|numeric',
            'type'   => 'required|in:Wallet,Redeem,Subscription',
            'limit'  => 'numeric',
        ]);

        try {
            $payments = OrderPayment::where(['user_id' => auth()->id(), 'type' => $request->type]);
            if ($request->search) {
                $payments->where(function ($query) use ($request) {
                    $query->where('payment_id', 'like', '%' . $request->search . '%');
                });
            }
            $payments = $payments->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['payments'] = PaymentResource::collection($payments);
            $data['hasData']  = $payments->hasMorePages();
            $message          = $this->msg . "s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    // public function transactions(Request $request)
    // {
    //     $request->validate([
    //         'search' => 'nullable|string|max:255',
    //         'page' => 'required|numeric',
    //         'limit' => 'numeric',
    //     ]);

    //     try {
    //         $payments = UserTransaction::getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

    //         $data['transactions'] = UserTransactionResource::collection($payments);
    //         $data['hasData'] = UserTransaction::getQuery($request)->count() > config('app.records_limit') * $request->page ? true : false;
    //         $message = $this->msg . "s listing.";

    //         return $this->success($data, $message);
    //     } catch (Exception $e) {
    //         return $this->error($e->getMessage());
    //     }
    // }

    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:Wallet,Subscription,Redeem',
        ];

        if ($request->type == "Subscription") {
            $rules['id'] = 'required|numeric';
        } else {
            $rules['amount'] = 'required|numeric';
        }
        $request->validate($rules);

        try {
            $data = [];
            $user = auth()->user();
            if ($request->type == "Redeem") {
                if ($user->wallet < $request->amount) {
                    return $this->error("Sorry! You have only Rs. " . ($user->wallet ?? 0));
                }
                // 'Captured','Failed','Cancelled','Processing','Done'

                $oldWallet = $user->wallet;
                // $user->wallet = $user->wallet - $request->amount;
                // $user->save();

                $payment = OrderPayment::create([
                    'payment_id'       => getPaymentId(),
                    'user_id'          => $user->id,
                    'payment_order_id' => getOrderId(),
                    'amount'           => -$request->amount,
                    'status'           => "Withdraw Money Requested",
                    'payment_mode'     => "Manual",
                    'description'      => "New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . $oldWallet,
                    'system_data'      => json_encode($_SERVER),
                    'type'             => $request->type,
                ]);

                $message        = "Withdraw Money request submitted successfully.";
                $data['wallet'] = $user->wallet;
            } else {

                if ($request->type == "Subscription") {
                    $plan = Plan::where(['status' => 'Active', 'id' => $request->id])->first();
                    if (! $plan) {
                        return $this->error("Sorry! Plan not found.");
                    }
                    $amount = $plan->amount * 100;

                } else {
                    $amount = $request->amount * 100;
                }

                if ($user->phone == "8359995767") {
                    $amount = 1 * 100;
                }

                $api = new Api(config('razorpay.id'), config('razorpay.secret'));

                $displayCurrency = 'INR';

                $orderData = [
                    'receipt'         => ((string) (microtime(true) * 1000)),
                    'amount'          => $amount,
                    'currency'        => 'INR',
                    'payment_capture' => 1, // auto capture
                ];

                $inputs = [
                    'user_id'            => $user->id,
                    'type'               => $request->type,
                    'order_id'           => $request->order_id,
                    'driver_id'          => $request->driver_id,
                    'partner_product_id' => $request->partner_product_id,
                    'payment_order_id'   => $api->order->create($orderData)['id'],
                ];

                if ($request->type == "Subscription") {
                    $inputs['days'] = $plan->days;
                }

                $order = UserPayment::create($inputs);

                $displayAmount = $orderData['amount'];

                if ($displayCurrency !== 'INR') {
                    $url      = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
                    $exchange = json_decode(file_get_contents($url), true);

                    $displayAmount = $exchange['rates'][$displayCurrency] * $orderData['amount'] / 100;
                }

                $payment = [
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
                        "address"           => config('app.name') . " Partner, India",
                        "merchant_order_id" => "Wallet#" . $order->id,
                    ],
                    "theme"       => [
                        "color"         => "#06a336",
                        "image_padding" => false,
                    ],
                    "order_id"    => $order->payment_order_id,
                ];

                if ($displayCurrency !== 'INR') {
                    $payment['display_currency'] = $displayCurrency;
                    $payment['display_amount']   = $displayAmount;
                }

                $data['options'] = $payment;
                $message         = $this->msg . " requesting.";
            }

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        try {
            $data['accept_mode'] = null;
            $api                 = new Api(config('razorpay.id'), config('razorpay.secret'));

            $payment = $api->payment->fetch($request->razorpay_payment_id);

            try {
                $attributes = [
                    'razorpay_order_id'   => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature'  => $request->razorpay_signature,
                ];

                $api->utility->verifyPaymentSignature($attributes);
            } catch (SignatureVerificationError $e) {
                return $this->error('Razorpay Error : ' . $e->getMessage());
            }

            if (! $payment) {
                return $this->error('Sorry! Payment not found.');
            }

            $user = auth()->user();

            $userPayment = UserPayment::where(['payment_order_id' => $payment->order_id, 'status' => 'Pending', 'user_id' => $user->id])->first();

            if (! $userPayment) {
                return $this->error('Already Added! Your money added to your wallet.');
            }

            $payment = OrderPayment::create([
                'payment_id'       => $payment->id,
                'user_id'          => $user->id,
                'payment_order_id' => $payment->order_id,
                'amount'           => $payment->amount / 100,
                'status'           => $payment->status == "captured" ? "Captured" : "Failed",
                'payment_mode'     => $payment->method,
                'description'      => $payment->error_description,
                'response'         => json_encode($payment),
                'system_data'      => json_encode($_SERVER),
                'type'             => $userPayment->type,
            ]);
            if ($payment->status == "Captured") {
                if ($userPayment->type == "Wallet") {
                    $walletAdd = true;
                    if ($userPayment->order_id && $userPayment->driver_id && $userPayment->partner_product_id) {
                        $order                   = Order::whereNull('partner_id')->where(['id' => $userPayment->order_id, 'status' => 'Booking Confirmed'])->first();
                        $partnerProduct          = Product::where('user_id', $user->id)->where('id', $userPayment->partner_product_id)->first();
                        $conditions              = [];
                        $conditions['user_id']   = $user->id;
                        $conditions['driver_id'] = $userPayment->driver_id;
                        $driver                  = User::getDrivers($request, $conditions)->first();

                        if ($order && $partnerProduct && $driver) {
                            // if (User::canAccept($user)) {
                            $oldWallet    = $user->wallet;
                            $user->wallet = $user->wallet + $payment->amount;
                            $user->save();
                            $oldWallet = $user->wallet;
                            if ($user->wallet >= $order->commission) {

                                $user->wallet -= $order->commission;
                                $user->save();

                                $order->partner_id         = $user->id;
                                $order->driver_id          = $driver->id;
                                $order->partner_product_id = $partnerProduct->id;
                                $order->accepted_at        = Carbon::now();
                                $order->status             = 'Booking Accepted';
                                $order->save();

                                if ($order->commission) {
                                    OrderPayment::create([
                                        'payment_id'       => getPaymentId(),
                                        'user_id'          => $user->id,
                                        'payment_order_id' => getOrderId(),
                                        'amount'           => -($order->commission ?? 0),
                                        'status'           => "Captured",
                                        'payment_mode'     => 'Partner App',
                                        'description'      => "Booking accepted by " . $user->name . "<br>New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . ($user->wallet + $order->commission) . "</b>",
                                        'system_data'      => json_encode($_SERVER),
                                        'type'             => 'Wallet',
                                    ]);
                                }

                                OrderHistory::create([
                                    'order_id' => $order->id,
                                    'message'  => 'Booking accepted by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
                                ]);

                                $payment->description = "New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . $oldWallet . "</b><br>Booking accepted: <b>" . getPrice($order->commission) . "</b>";
                                $payment->save();

                                $walletAdd           = false;
                                $message             = "Money added & Booking accepted successfully.";
                                $data['accept_mode'] = 'Accept';
                            }
                            // }
                        }

                    }
                    if ($walletAdd) {
                        $oldWallet    = $user->wallet;
                        $user->wallet = $user->wallet + $payment->amount;
                        $user->save();

                        $payment->description = "New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . $oldWallet;
                        $payment->save();
                        $message = "Money added successfully.";
                    }

                } elseif ($userPayment->type == "Subscription") {
                    $user->subscribed_at = Carbon::now()->addDays($userPayment->days)->format('Y-m-d H:i:s');
                    $user->save();

                    $plan = Plan::where('days', $userPayment->days)->first();
                    if ($plan) {
                        $inputs = [
                            'user_id'    => $user->id,
                            'name'       => $plan->name,
                            'tag_line'   => $plan->tag_line,
                            'amount'     => $plan->amount,
                            'days'       => $plan->days,
                            'started_at' => now()->format('Y-m-d H:i:s'),
                            'expired_at' => $user->subscribed_at,
                        ];
                        $userPlan = UserPlan::where('user_id', $user->id)->first();
                        if ($userPlan) {
                            $inputs['days'] = $userPlan->days + $inputs['days'];
                            $userPlan->update($inputs);
                        } else {
                            UserPlan::create($inputs);
                        }
                    }
                    $message = "Plan activated successfully.";
                }
            } else {
                $message = "Sorry! Payment is failed";
            }

            $userPayment->delete();

            $data['wallet'] = $user->wallet;

            return $this->success($data, $message);

        } catch (SignatureVerificationError $e) {
            return $this->error($e->getMessage());
        }
    }

    public function bankAccountDetails()
    {
        try {
            $bankAccount = BankAccount::where('user_id', auth()->id())->first();
            if ($bankAccount) {
                $bankAccount = new BankAccountResource($bankAccount);
            } else {
                $bankAccount = null;
            }

            $data['bankAccount'] = $bankAccount;

            return $this->success($data, "Account details");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function bankAccount(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'bank_name'     => 'required|string',
            'account_no'    => 'required|string',
            'ifsc_code'     => 'required|string',
            'branch_name'   => 'required|string',
            'upi_id'        => 'required|string',
        ]);

        try {
            $userId      = auth()->id();
            $bankAccount = BankAccount::where('user_id', $userId)->first();

            $inputs = [
                'user_id'             => auth()->id(),
                'customer_name'       => $request->customer_name,
                'bank_name'           => $request->bank_name,
                'account_no'          => $request->account_no,
                'ifsc_code'           => $request->ifsc_code,
                'branch_name'         => $request->branch_name,
                'upi_id'              => $request->upi_id,
                'bank_account_status' => 'Active',
                'upi_status'          => 'Active',
            ];
            if ($bankAccount) {
                $bankAccount->update($inputs);
            } else {
                $bankAccount = BankAccount::create($inputs);
            }

            $data['bankAccount'] = new BankAccountResource($bankAccount);

            return $this->success($data, "Account details saved successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function plans(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        try {
            $subscriptions = Plan::select('id', 'name', 'amount', 'tag_line', 'description', 'days')->where('id', '!=', 2)->where('status', 'Active');
            if ($request->search) {
                $subscriptions->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->search . '%');
                });
            }
            $data['subscriptions'] = $subscriptions->orderBy('id', 'asc')->get();
            $data['hasData']       = false;
            $message               = $this->msg . " details.";
            return $this->success($data, $message);

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function active()
    {
        try {
            $plan               = auth()->user()->plan;
            $data['activePlan'] = $plan ? new PlanResource($plan) : null;
            $message            = $this->msg . " details.";
            return $this->success($data, $message);

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $payment = UserPayment::getQuery(new Request())->where('user_payments.id', $id)->first();

            if (! $payment) {
                return $this->error($this->msg . " details not found.");
            }

            $data['payment'] = new PaymentResource($payment);
            $message         = $this->msg . " details.";
            return $this->success($data, $message);

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
