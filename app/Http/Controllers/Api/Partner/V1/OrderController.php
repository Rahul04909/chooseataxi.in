<?php
namespace App\Http\Controllers\Api\Partner\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V1\OrderResource;
use App\Http\Resources\Api\Partner\V1\ProductResource;
use App\Http\Resources\Api\Partner\V1\UserResource;
use App\Models\GoogleNotificationToken;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderPayment;
use App\Models\Package;
use App\Models\Product;
use App\Models\ServiceCity;
use App\Models\User;
use App\Models\UserTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Order";
    }

    public function index(Request $request)
    {
        $request->validate([
            'search'     => 'nullable|string|max:255',
            'list_type'  => 'required|numeric|in:1,2,3,4,5,6',
            'status'     => 'nullable|in:Booking Confirmed,Booking Cancelled,Booking Refunded,Booking Completed,Booking Accepted',
            'page'       => 'required|numeric',
            'start_date' => 'nullable|string',
            'start_end'  => 'nullable|string',
        ]);

        try {
            $user = auth()->user();

            $conditions['order_by']    = $request->list_type == 5 ? 1 : 2;
            $conditions['partner_app'] = true;
            $data['canAccept']         = User::canAccept($user);
            $data['bookings']          = OrderResource::collection(Order::getQuery($request, $conditions)->paginate($request->limit ? $request->limit : config('app.records_limit')));
            $data['hasData']           = Order::getQuery($request, $conditions)->count() > config('app.records_limit') * $request->page ? true : false;
            $conditions                = [];
            $conditions['user_id']     = $user->id;
            $data['users']             = UserResource::collection(User::getDrivers(new Request(), $conditions)->whereNotNull('name')->get());
            $data['cars']              = ProductResource::collection(Product::where(['user_id' => $conditions['user_id'], 'booking' => 'Yes'])->get());
            $data['wallet']            = round($user->wallet ?? 0);

            $message = $this->msg . "s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'id'         => 'nullable|numeric',
            'product_id' => 'required|numeric',
            'name'       => 'required|string|max:255',
            'phone_code' => 'required|numeric',
            'phone'      => 'required|numeric:digits:10',
            'pickup'     => 'required|string',
            'plat'       => 'required|string',
            'plng'       => 'required|string',
            'start_date' => 'required|string',
            'start_time' => 'required|string',
            'end_date'   => 'required|string',
            'end_time'   => 'required|string',
            'type'       => 'required|in:One Way Trip,Round Trip,Local / Rental Trip',
        ];

        if (in_array($request->type, ['One Way Trip', 'Round Trip'])) {
            $rules['drop'] = 'required|string';
        }

        if ($request->type == 'Local / Rental Trip') {
            $rules['city_id']    = 'required|numeric|string';
            $rules['package_id'] = 'required|numeric|string';
        }

        $request->validate($rules);

        try {
            if (in_array($request->type, ['One Way Trip', 'Round Trip'])) {
                $request->drop = json_decode($request->drop);
                $request->city = $request->city_id = $request->package = $request->package_id = null;
            }

            $user = auth()->user();

            $profile = [
                'name'                   => $user->name,
                'phone'                  => $user->phone,
                'email'                  => $user->email,
                'driving_license_number' => $user->driving_license_number,
                'aadhar_card_number'     => $user->aadhar_card_number,
                'image'                  => $user->getImage('image', 'x200'),
                'aadhar_card_image'      => $user->getImage('aadhar_card_image', 'x200'),
                'aadhar_card_image2'     => $user->getImage('aadhar_card_image2', 'x200'),
                'driving_license_image'  => $user->getImage('driving_license_image', 'x200'),
            ];

            foreach ($profile as $value) {

                if (! $value) {
                    return $this->error('Sorry! Please complete your profile.');
                }
            }

            $order = null;
            if ($request->id) {
                $order = Order::whereIn('status', ['Booking Confirmed', 'Booking Cancelled'])->where(['creator_id' => $user->id, 'id' => $request->id])->first();
                if (! $order) {
                    return $this->error("Sorry! Booking can not update.");
                }
            }

            $product = Product::whereHas('collections', function ($query) {
                $query->where(['status' => 'Active', 'option_id' => 5]);
            })->where(['status' => 'active', 'booking' => 'No', 'id' => $request->product_id])->first();

            if (! $product) {
                return $this->error('Sorry! Vehicle not found.');
            }

            if ($request->type == 'Local / Rental Trip') {

                $city = ServiceCity::where(['status' => 'Active', 'id' => $request->city_id])->first();

                if (! $city) {
                    return $this->error('Sorry! City not found.');
                }

                $package = Package::where(['status' => 'Active', 'id' => $request->package_id, 'type' => 'Partner App'])->first();

                if (! $package) {
                    return $this->error('Sorry! Package not found.');
                }
                $startDateTime     = Carbon::parse($request->start_date . ' ' . $request->start_time);
                $endDateTime       = $startDateTime->addHours($package->total_hours);
                $request->end_date = $endDateTime->format('Y-m-d');
                $request->end_time = $endDateTime->format('H:i');
                $request->city     = $city->name;
                $request->package  = $package->name;
                $request->drop     = null;
            }
            $inputs = [
                'name'                 => $request->name,
                'phone_code'           => $request->phone_code,
                'phone'                => $request->phone,
                'type'                 => $request->type,
                'pickup'               => $request->pickup,
                'plat'                 => $request->plat,
                'plng'                 => $request->plng,
                'drop'                 => (object) $request->drop,
                'start_date'           => $request->start_date,
                'start_time'           => $request->start_time,
                'end_date'             => $request->end_date,
                'end_time'             => $request->end_time,
                'total_days'           => totalDays($request->start_date, $request->end_date),
                'package'              => $request->package,
                'city'                 => $request->city,
                'product_name'         => $product->name,
                'terms_and_conditions' => $product->description,
                'toll'                 => $request->toll,
                'tax'                  => $request->tax,
                'carrier'              => $request->carrier,
                'driver_allowance'     => $request->driver_allowance,
                'parking'              => 'Excluded',
                'extra_per_km'         => $request->extra_per_km ?? 0,
                'distance'             => $request->distance,
                'commission'           => $request->commission,
                'subtotal'             => $request->total,
                'total'                => $request->total,
                'paid_amount'          => 0,
                'due_amount'           => $request->total,
                'total_seats'          => $product->total_seats,
                'cancellation'         => $product->cancellation,
                'image'                => $product->image,
                'product_id'           => $product->id,
                'city_id'              => $request->city_id,
                'package_id'           => $request->package_id,
                'status'               => $request->status,
                'note'                 => $request->note,
            ];
            if ($order) {
                $order->update($inputs);
            } else {
                $inputs = array_merge($inputs, [
                    'order_no'      => getOrderNo(true),
                    'invoice_no'    => getInvoiceNo(),
                    'booking_url'   => config('app.url'),
                    'source_url'    => config('app.url'),
                    'user_id'       => $user->id,
                    'email'         => $user->email,
                    'creator_id'    => $user->id,
                    'night_charges' => 'Included',
                    'show_in_app'   => 'Yes',
                    'payment_mode'  => 'Offline',
                    'posted_from'   => 'Partner App',
                ]);
                $order = Order::create($inputs);
            }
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
            $order->save();

            if (in_array($order->status, ['Booking Confirmed'])) {
                \App\Models\GoogleNotificationToken::bookingConfirmed($order);
            }
            $data = [];
            return $this->success($data, "Booking " . ($order ? 'updated' : 'posted') . " successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $request->validate([
            'list_type' => 'required|numeric|in:1,2,3,4,5,6',
        ]);
        try {
            $user = auth()->user();
            if ($id) {
                $conditions['partner_app'] = true;

                $order = Order::getQuery($request, $conditions)->where(['orders.id' => $id])->where('orders.status', '!=', 'Pending')->first();

                if (! $order) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['booking'] = new OrderResource($order);
            } else {
                $data['booking'] = null;
            }

            $conditions            = [];
            $data['canAccept']     = User::canAccept($user);
            $conditions['user_id'] = auth()->id();
            $data['users']         = UserResource::collection(User::getDrivers(new Request(), $conditions)->get());
            $data['cars']          = ProductResource::collection(Product::where(['user_id' => $conditions['user_id'], 'booking' => 'Yes'])->get());

            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create($id)
    {
        try {
            $userId = auth()->id();
            if ($id) {
                $conditions['partner_app'] = false;

                $order = Order::getQuery(new Request(), $conditions)->where(['orders.creator_id' => $userId])->whereIn('orders.status', ['Booking Confirmed', 'Booking Cancelled'])->where('orders.id', $id)->first();

                if (! $order) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['booking'] = new OrderResource($order);
            } else {
                $data['booking'] = null;
            }
            $data['cars'] = Product::where(['status' => 'Active'])
                ->whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                ->orderBy('position', 'asc')
                ->limit(10)
                ->get();
            $data['cities'] = ServiceCity::select('id', 'name')->where(['status' => 'Active'])
                ->orderBy('name', 'ASC')
                ->get();
            $data['packages'] = Package::select('id', 'name')->where(['status' => 'Active', 'type' => 'Partner App'])
                ->orderBy('position', 'ASC')
                ->get();
            $data['terms'] = view('api.partner.terms-of-bookings')->render();

            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function accept(Request $request, $id)
    {
        $request->validate([
            'partner_product_id' => 'required|numeric',
            'driver_id'          => 'required|numeric',
        ]);

        try {
            $user = auth()->user();

            $profile = [
                'name'                   => $user->name,
                'phone'                  => $user->phone,
                'email'                  => $user->email,
                'driving_license_number' => $user->driving_license_number,
                'aadhar_card_number'     => $user->aadhar_card_number,
                'image'                  => $user->getImage('image', 'x200'),
                'aadhar_card_image'      => $user->getImage('aadhar_card_image', 'x200'),
                'aadhar_card_image2'     => $user->getImage('aadhar_card_image2', 'x200'),
                'driving_license_image'  => $user->getImage('driving_license_image', 'x200'),
            ];

            foreach ($profile as $value) {

                if (! $value) {
                    return $this->error('Sorry! Please complete your profile.');
                }
            }

            $order = Order::whereNull('partner_id')->where(['id' => $id, 'status' => 'Booking Confirmed'])->first();

            if (! $order) {
                return $this->error('Sorry! Booking accepted by other partner');
            }

            if ($order->creator_id == $user->id) {
                return $this->error('Sorry! You are poster of this booking.');
            }

            if (! $order) {
                return $this->error('Sorry! This booking is already booked.');
            }

            if (! $user->subscribed_at) {
                return $this->error("Sorry! You don't have any active plan.");
            }

            if (! User::canAccept($user)) {
                return $this->error("Sorry! Your plan is expired.");
            }

            if (! $user->wallet || $user->wallet <= 0) {
                return $this->error("You don't have wallet money for accepting booking.");
            }

            if ($user->wallet < $order->commission) {
                return $this->error("Please Add balance | Rs. " . ($order->commission - $user->wallet));
            }

            $partnerProduct = Product::where('user_id', $user->id)->where('id', $request->partner_product_id)->first();

            if (! $partnerProduct) {
                return $this->error('Sorry! Car not found.');
            }

            // $orders = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted'])->get()->count();

            // if ($orders > 3) {
            //     return $this->error('Sorry! Please complete your previous bookings.');
            // }

            $conditions['user_id']   = $user->id;
            $conditions['driver_id'] = $request->driver_id;

            $driver = User::getDrivers($request, $conditions)->first();

            if (! $driver) {
                return $this->error(User::getDrivers($request, $conditions)->toRawSql());
                return $this->error('Sorry! Driver not found.');
            }

            $user->wallet -= $order->commission;
            $user->save();

            UserTransaction::create([
                'order_id'    => $order->id,
                'user_id'     => $user->id,
                'name'        => "Booking Accepted",
                'amount'      => $order->commission ?? 0,
                'status'      => "Booking accepted by " . $user->name,
                'description' => "Booking Commission is : <b>" . $order->commission . "</b> <br>New Wallet Amount: <b>" . ($user->wallet - $order->commission) . "</b><br>Old Wallet Amount: <b>" . $user->wallet . "</b>",
            ]);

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

            $data['wallet'] = auth()->user()->wallet;

            GoogleNotificationToken::order($order);

            return $this->success($data, 'Booking accepted successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function modify(Request $request, $id)
    {
        $request->validate([
            'partner_product_id' => 'required|numeric',
            'driver_id'          => 'required|numeric',
        ]);

        try {
            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted'])->where('id', $id)->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            $partnerProduct = Product::where('user_id', $user->id)->where('id', $request->partner_product_id)->first();

            if (! $partnerProduct) {
                return $this->error('Sorry! Car not found.');
            }

            $conditions['user_id']   = $user->id;
            $conditions['driver_id'] = $request->driver_id;

            $driver = User::getDrivers($request, $conditions)->first();

            if (! $driver) {
                return $this->error('Sorry! Driver not found.');
            }

            // UserTransaction::create([
            //     'order_id' => $order->id,
            //     'user_id' => $user->id,
            //     'name' => "Booking Modified",
            //     'amount' => $order->commission ?? 0,
            //     'status' => "Booking modified by " . $user->name,
            //     'description' => "Booking Commission is : <b>" . $order->commission . "</b> <br>New Wallet Amount: <b>" . ($user->wallet - $order->commission) . "</b><br>Old Wallet Amount: <b>" . $user->wallet . "</b>",
            // ]);

            $order->driver_id          = $driver->id;
            $order->partner_product_id = $partnerProduct->id;
            $order->modified_at        = Carbon::now();
            $order->save();

            OrderHistory::create([
                'order_id' => $order->id,
                'message'  => 'Booking modified by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
            ]);

            return $this->successMessage('Booking modified successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function cancel(Request $request, $id)
    {
        try {

            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted'])->where('id', $id)->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            $date1     = Carbon::now();
            $date2     = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));
            $startDiff = $date2->diffInMinutes($date1, false);

            if ($startDiff > 0) {
                return $this->error('Sorry! Trip can not be cancelled after start date & time');
            }

            $penalty = Order::penalty($order);

            // UserTransaction::create([
            //     'order_id' => $order->id,
            //     'user_id' => $user->id,
            //     'name' => "Booking cancelled",
            //     'amount' => $order->commission ?? 0,
            //     'status' => "Booking cancelled by " . $user->name,
            //     'description' => "Booking Cancellation Penalty is : <b>Rs. " . $penalty . "</b> <br>New Wallet Amount: <b>" . ($user->wallet + $order->commission - $penalty) . "</b><br>Old Wallet Amount: <b>" . $user->wallet . "</b>",
            // ]);

            $user->wallet = $user->wallet + $order->commission - $penalty;
            $user->save();

            $order->accepted_at        = null;
            $order->cancelled_at       = null;
            $order->completed_at       = null;
            $order->refunded_at        = null;
            $order->modified_at        = null;
            $order->partner_id         = null;
            $order->driver_id          = null;
            $order->partner_product_id = null;
            $order->status             = 'Booking Confirmed';
            $order->save();

            OrderPayment::create([
                'payment_id'       => getPaymentId(),
                'user_id'          => $user->id,
                'payment_order_id' => getOrderId(),
                'amount'           => -($order->commission ?? 0),
                'status'           => "Captured",
                'description'      => "Booking cancelled by " . $user->name . "<br>New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . ($user->wallet + $penalty) . "</b>",
                'payment_mode'     => 'Partner App',
                'system_data'      => json_encode($_SERVER),
                'type'             => 'Wallet',
            ]);

            OrderHistory::create([
                'order_id' => $order->id,
                'message'  => 'Booking cancelled by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
            ]);

            $data['wallet'] = auth()->user()->wallet;

            GoogleNotificationToken::order($order);

            return $this->success($data, 'Booking cancelled successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function penalty(Request $request, $id)
    {
        try {

            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted', 'id' => $id])->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            $date1     = Carbon::now();
            $date2     = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));
            $startDiff = $date2->diffInMinutes($date1, false);

            if ($startDiff > 0) {
                return $this->error('Sorry! Trip can not be cancelled after start date & time');
            }

            $data['penalty'] = getPrice(Order::penalty($order));

            return $this->success($data, 'Booking penalty will be applied.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function complete(Request $request, $id)
    {
        try {
            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted'])->where('id', $id)->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            $date1   = Carbon::now();
            $date2   = Carbon::parse($order->end_date->format('Y-m-d') . ' ' . $order->end_date->format('H:i:s'));
            $endDiff = $date2->diffInMinutes($date1, false);

            if ($endDiff < 0) {
                return $this->error('Sorry! Trip can not be completed before end date & time.');
            }

            if ($order->status == "Booking Completed") {
                return $this->error('Sorry! Your Booking already completed.');
            }

            $order->completed_at = Carbon::now();
            $order->status       = 'Booking Completed';
            $order->rewards      = 1;
            $order->save();

            OrderHistory::create([
                'order_id' => $order->id,
                'message'  => 'Booking completed by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
            ]);

            // $user->wallet = $user->wallet + $order->total;
            // $user->save();

            $wallet = $user->wallet;

            // OrderPayment::create([
            //     'payment_id' => getPaymentId(),
            //     'user_id' => $user->id,
            //     'payment_order_id' => getOrderId(),
            //     'amount' => $order->total,
            //     'status' => "Processed",
            //     'description' => "Booking completed by " . $user->name . "<br>New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . ($user->wallet - $order->total) . "</b>",
            //     'payment_mode' => 'Partner App',
            //     'system_data' => json_encode($_SERVER),
            //     'type' => 'Wallet',
            // ]);

            if ($order->commission) {
                $creator = User::where('id', $order->creator_id)->first();

                if ($creator) {
                    $serviceCharge = config('company.booking_service_charge');

                    $oldWallet       = $creator->wallet;
                    $creator->wallet = $creator->wallet + $order->commission - $serviceCharge;
                    $creator->save();

                    OrderPayment::create([
                        'payment_id'       => getPaymentId(),
                        'user_id'          => $creator->id,
                        'payment_order_id' => getOrderId(),
                        'amount'           => $order->total,
                        'status'           => "Processed",
                        'description'      => "Booking completed by " . $user->name . "<br>New Wallet Amount: <b>" . ($creator->wallet) . "</b><br>Old Wallet Amount: <b>" . ($oldWallet) . "</b>",
                        'payment_mode'     => 'Partner App',
                        'system_data'      => json_encode($_SERVER),
                        'type'             => 'Wallet',
                    ]);
                }
            }

            $data['wallet'] = $wallet;

            GoogleNotificationToken::order($order);

            return $this->success($data, 'Booking completed successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
        $user = auth()->user();
    }

    // , "accepted_at", "cancelled_at", "completed_at", "refunded_at"

    public function sendSms($order)
    {
        // $message = urlencode("Thank you for placing your order - ".$order->order_no."\nKARTFD");

        // $client = new \GuzzleHttp\Client();
        // $client->request('GET', env('SMS_API_URL').'?authkey='.env('SMS_KEY').'&mobiles='.$order->user->phone.'&message='.$message.'&sender='.env('SENDER_ID').'&route='.env('SMS_ROUTE_TR').'&Template_ID=1507167039396046679');

        // $message = urlencode("New order placed - ".$order->order_no."\nKARTFD\n".$order->user->name);

        // $client = new \GuzzleHttp\Client();
        // $client->request('GET', env('SMS_API_URL').'?authkey='.env('SMS_KEY').'&mobiles=9953677947,8847464206,8847464206,9870404502&message='.$message.'&sender='.env('SENDER_ID').'&route='.env('SMS_ROUTE_TR').'&Template_ID=1507167039410245504');
    }

    public function destroy($id)
    {
        try {

            $order = Order::where(['creator_id' => auth()->id(), 'id' => $id])->first();
            if (! $order) {
                return $this->error("Sorry! Booking not found.");
            }
            if ($order->status != "Booking Confirmed") {
                return $this->error("Sorry! Booking confirmed only delete");
            }
            $order->delete();
            $message = $this->msg . " deleted successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}