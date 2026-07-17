<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\ChatHistoryResource;
use App\Http\Resources\Api\Partner\V2\OrderResource;
use App\Http\Resources\Api\Partner\V2\OrderReviewResource;
use App\Http\Resources\Api\Partner\V2\ProductResource;
use App\Http\Resources\Api\Partner\V2\UserResource;
use App\Models\Chat;
use App\Models\Enquiry;
use App\Models\GoogleNotificationToken;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderPayment;
use App\Models\OrderReview;
use App\Models\Package;
use App\Models\Product;
use App\Models\ServiceCity;
use App\Models\Type;
use App\Models\User;
use App\Models\UserPayment;
use App\Models\UserTransaction;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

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
            'list_type'  => 'required|numeric|in:1,2,3,4,5,6,7,8',
            'status'     => 'nullable|in:Booking Confirmed,Booking Cancelled,Booking Refunded,Booking Completed,Booking Accepted',
            'page'       => 'required|numeric',
            'is_partner' => 'required|in:0,1',
            'start_date' => 'nullable|string',
            'start_end'  => 'nullable|string',
        ]);
        try {
            $user = auth()->user();

            $conditions['order_by'] = $request->is_partner ? ($request->list_type == 5 ? 1 : 2) : 3;

            $conditions['partner_app'] = true;
            $conditions['is_partner']  = $request->is_partner;
            $data['canAccept']         = User::canAccept($user);
            $orders                    = Order::getNewQuery($request, $conditions)->paginate($request->limit ? $request->limit : config('app.records_limit'));
            $data['bookings']          = OrderResource::collection($orders);
            $data['hasData']           = $orders->hasMorePages();
            $data['hasPlan']           = $user->plan ? true : false;

            if ($request->page == 1) {
                $conditions            = [];
                $conditions['user_id'] = $user->id;
                $data['users']         = UserResource::collection(User::getDrivers(new Request(), $conditions)->get());
                $data['products']      = ProductResource::collection(Product::where(['user_id' => $conditions['user_id'], 'booking' => 'Yes'])->get());

                $data['cars'] = Product::select('id', 'name')->where(['status' => 'Active'])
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
                $data['typesCompatibility'] = Type::select('name', 'compatibility')->get()->toArray();

            } else {
                $data['users'] = $data['products'] = $data['cars'] = $data['cities'] = $data['packages'] = $data['typesCompatibility'] = [];
            }
            $data['wallet'] = round($user->wallet ?? 0);

            $message = $this->msg . "s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function sendNotification()
    {
        $filters = [
            'vehicle_types'    => 'SUV',
            'trip_types'       => 'Round Trip',
            'pickup_locations' => 'Delhi',
            'drop_locations'   => 'Chennai',
        ];

        $query = NotificationPreference::query();

        foreach ($filters as $field => $value) {
            $query->whereJsonContains($field, $value);
        }

        $matched = $query->with('user')->get();
    }

    public function store(Request $request)
    {
        $rules = [
            'id'         => 'nullable|numeric',
            'product_id' => 'required|numeric',
            'name'       => 'required|string|max:255',
            'phone_code' => 'required|string',
            'phone'      => 'required|numeric:digits:10',
            'pickup'     => 'required|string',
            'plat'       => 'required|numeric',
            'plng'       => 'required|numeric',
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
                'name'                 => $user->name,
                'phone_code'           => $request->phone_code,
                'phone'                => $user->phone,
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
                'tax'                  => $request->toll,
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
                'is_profile_hide'      => $request->is_profile_hide,
                'is_best_quote'        => $request->is_best_quote,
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

            $data            = [];
            $data['id']      = $order->id;
            $data['booking'] = new OrderResource($order);
            GoogleNotificationToken::bookingStatusNotification($order);
            return $this->success($data, "Booking " . ($order ? 'updated' : 'posted') . " successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeCustomer(Request $request)
    {
        $rules = [
            'id'         => 'nullable|numeric',
            'product_id' => 'required|numeric',
            'name'       => 'required|string|max:255',
            'phone_code' => 'required|string',
            'phone'      => 'required|numeric:digits:10',
            'pickup'     => 'required|string',
            'plat'       => 'required|numeric',
            'plng'       => 'required|numeric',
            'start_date' => 'required|string',
            'start_time' => 'required|string',
            'end_date'   => 'required|string',
            'end_time'   => 'required|string',
            'type'       => 'required|in:One Way Trip,Round Trip,Local / Rental Trip,Airport Transfer',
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
            $user = auth()->user();
            if ($request->id) {
                $order = Order::where('posted_from', 'Customer App')->where(['creator_id' => $user->id, 'id' => $request->id])->first();
                if ($order) {
                    return $this->error("Sorry! Customer app booking can not update in partner app.");
                }
            }

            if (in_array($request->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
                $request->drop = json_decode($request->drop);
                $request->city = $request->city_id = $request->package = $request->package_id = null;
            }

            $product = Product::where(['status' => 'active', 'id' => $request->product_id])->first();

            if (! $product) {
                return $this->error('Sorry! Vehicle not found.');
            }

            if ($request->type == 'Local / Rental Trip') {

                $city = ServiceCity::where(['status' => 'Active', 'id' => $request->city_id])->first();

                if (! $city) {
                    return $this->error('Sorry! City not found.');
                }

                $package = Package::where(['status' => 'Active', 'id' => $request->package_id, 'type' => 'Local Package'])->first();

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
                'order_no'             => getOrderNo(true),
                'invoice_no'           => getInvoiceNo(),
                'booking_url'          => config('app.url'),
                'source_url'           => config('app.url'),
                'user_id'              => $user->id,
                'email'                => $user->email,
                'creator_id'           => $user->id,
                'night_charges'        => 'Included',
                'show_in_app'          => 'Yes',
                'payment_mode'         => 'Offline',
                'posted_from'          => 'Customer App',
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
                'toll'                 => $request->toll ?? 'Included',
                'tax'                  => $request->tax ?? 'Included',
                'carrier'              => $request->carrier ?? 'No',
                'driver_allowance'     => $request->driver_allowance ?? 'Included',
                'parking'              => 'Excluded',
                'extra_per_km'         => $request->extra_per_km ?? 0,
                'distance'             => $request->distance,
                'commission'           => 100,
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
                'status'               => 'Booking Pending',
                'note'                 => $request->note,
                'is_profile_hide'      => $request->is_profile_hide,
                'is_best_quote'        => $request->is_best_quote,
            ];

            $order = Order::create($inputs);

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

            $data            = [];
            $data['id']      = $order->id;
            $data['booking'] = new OrderResource($order);
            GoogleNotificationToken::bookingStatusNotification($order);
            return $this->success($data, "Booking " . ($order ? 'updated' : 'posted') . " successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $user            = auth()->user();
            $data['booking'] = $data['review'] = null;
            if ($id) {
                $order = Order::getNewQuery($request, [])->where(['orders.id' => $id])->first();

                if (! $order) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['booking'] = new OrderResource($order);
                $data['review']  = $order->review ? new OrderReviewResource($order->review) : null;
            }

            if (! @$request->socket) {
                $conditions            = [];
                $data['canAccept']     = User::canAccept($user);
                $conditions['user_id'] = auth()->id();
                $data['users']         = UserResource::collection(User::getDrivers(new Request(), $conditions)->get());
                $data['cars']          = ProductResource::collection(Product::where(['user_id' => $conditions['user_id'], 'booking' => 'Yes'])->get());

            }
            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function cities()
    {
        try {
            $data['cities'] = ServiceCity::select('id', 'name')->where(['status' => 'Active'])
                ->orderBy('name', 'ASC')
                ->get();

            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function packages()
    {
        try {

            $data['packages'] = Package::getCityQuery()
                ->where(['packages.status' => 'Active', 'packages.type' => 'Local Package'])
                ->orderBy('packages.position', 'ASC')
                ->get();

            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function createCustomer()
    {
        try {
            $data['cities'] = ServiceCity::select('id', 'name')->where(['status' => 'Active'])
                ->orderBy('name', 'ASC')
                ->get();
            $data['packages'] = Package::getCityQuery()
                ->where(['packages.status' => 'Active', 'packages.type' => 'Local Package'])
                ->orderBy('packages.position', 'ASC')
                ->get();

            $message = $this->msg . " found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function searchCustomer(Request $request)
    {

        if (! in_array($request->trip, [1, 2, 3, 4])) {
            return $this->error("Sorry! Cab not found.");
        }
        $rules = [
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
            $rules['city_id']    = 'required';
            $rules['package_id'] = 'required';
        }
        $request->validate($rules);

        try {
            $conditions                = [];
            $conditions['collections'] = [$request->trip];
            if ($request->trip == 3) {
                $conditions['packages'] = [$request->package_id];
            }

            $conditions['order_by'] = 1;
            $products               = Product::getListingQuery($request, $conditions)->get();
            if (! $products->count()) {
                $products = collect();
            }
            $user = auth()->user();

            $request->phone_code = '91';
            $request->phone      = $user->phone;
            $request->source_url = 'https://play.google.com/store/apps/details?id=in.chooseataxi.partner&hl=en_IN';
            $cabsFareData        = getCabsFareData($request, $products, true);
            $data['inputs']      = $cabsFareData['inputs'];
            $data['products']    = $cabsFareData['cabs'];

            Enquiry::create([
                'request_no'  => getRequestId(),
                'status'      => 'Scheduled',
                'user_id'     => $user->id,
                'type'        => 'Search Cab',
                'phone'       => $request->phone,
                'custom_data' => (object) $data,
            ]);

            $message = "Cabs found.";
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

                $order = Order::getNewQuery(new Request(), $conditions)->where(['orders.creator_id' => $userId])->whereIn('orders.status', ['Booking Pending', 'Booking Confirmed', 'Booking Cancelled'])->where('orders.id', $id)->first();

                if (! $order) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['booking'] = new OrderResource($order);
            } else {
                $data['booking'] = null;
            }
            $data['cars'] = Product::select('id', 'name')->where(['status' => 'Active'])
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

            if ($user->wallet < 300) {
                return $this->error('Sorry! A minimum wallet balance of ₹ 300 is required. Please add funds to your wallet to accept this booking.');
            }

            $profile = [
                'name'                   => $user->name,
                'phone'                  => $user->phone,
                'email'                  => $user->email,
                'driving_license_number' => $user->driving_license_number,
                'aadhar_card_number'     => $user->aadhar_card_number,
                'image'                  => $user->getImage('image', 'x600'),
                'aadhar_card_image'      => $user->getImage('aadhar_card_image', 'x600'),
                'aadhar_card_image2'     => $user->getImage('aadhar_card_image2', 'x600'),
                'driving_license_image'  => $user->getImage('driving_license_image', 'x600'),
            ];

            foreach ($profile as $value) {

                if (! $value) {
                    return $this->error('Sorry! Please complete your profile.');
                }
            }

            $order = Order::whereNull('partner_id')->whereIn('status', ['Booking Pending', 'Booking Confirmed'])->where(['id' => $id])->first();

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

            // if (! $user->wallet || $user->wallet <= 0) {
            //     return $this->error("You don't have wallet money for accepting booking.");
            // }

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
                return $this->error('Sorry! Driver not found.');
            }

            if ($user->wallet < $order->commission) {
                // return $this->error("Please Add balance | Rs. " . ($order->commission - $user->wallet));
                $walletNeeded = $order->commission - $user->wallet;
                $api          = new Api(config('razorpay.id'), config('razorpay.secret'));

                $displayCurrency = 'INR';

                $orderData = [
                    'receipt'         => ((string) (microtime(true) * 1000)),
                    'amount'          => $walletNeeded * 100,
                    // 'amount'          => $user->phone == "8359995767" ? 100 : $walletNeeded * 100,
                    'currency'        => 'INR',
                    'payment_capture' => 1, // auto capture
                ];

                $inputs = [
                    'user_id'            => $user->id,
                    'type'               => "Wallet",
                    'order_id'           => $order->id,
                    'driver_id'          => $request->driver_id,
                    'partner_product_id' => $request->partner_product_id,
                    'payment_order_id'   => $api->order->create($orderData)['id'],
                ];

                $userPayment = UserPayment::create($inputs);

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
                        "merchant_order_id" => "Wallet#" . $userPayment->id,
                    ],
                    "theme"       => [
                        "color"         => "#06a336",
                        "image_padding" => false,
                    ],
                    "order_id"    => $userPayment->payment_order_id,
                ];

                if ($displayCurrency !== 'INR') {
                    $payment['display_currency'] = $displayCurrency;
                    $payment['display_amount']   = $displayAmount;
                }

                $data['accept_mode'] = 'Wallet';
                $data['options']     = $payment;
                $message             = $this->msg . " requesting.";
                return $this->success($data, $message);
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
                    'order_no'         => $order->order_no,
                ]);
            }

            OrderHistory::create([
                'order_id' => $order->id,
                'message'  => 'Booking accepted by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
            ]);

            $data['wallet'] = auth()->user()->wallet;

            $data['booking']     = new OrderResource($order);
            $data['accept_mode'] = 'Accept';

            GoogleNotificationToken::bookingStatusNotification($order);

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

            $data['booking']     = new OrderResource($order);
            $data['accept_mode'] = 'Accept';

            GoogleNotificationToken::bookingStatusNotification($order);

            return $this->success($data, 'Booking modified successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function cancel(Request $request, $id)
    {
        try {

            $user  = auth()->user();
            $order = Order::where('id', $id)->where(function ($query) use ($user) {
                $query->where('creator_id', $user->id)->orWhere('partner_id', $user->id);
            })->whereIn('status', ['Booking Confirmed', 'Booking Pending', 'Booking Accepted'])->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            if (in_array($order->status, ['Booking Confirmed', 'Booking Pending'])) {
                $order->status = 'Booking Cancelled';
                $order->save();
                $data['booking'] = new OrderResource($order);

                return $this->success($data, 'Booking cancelled successfully.');
            }

            $date1     = Carbon::now();
            $date2     = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));
            $startDiff = $date2->diffInMinutes($date1, false);

            if ($startDiff > 0 && $order->partner_id == $user->id) {
                return $this->error('Sorry! Trip can not be cancelled after start date & time');
            }

            $penalty = $order->partner_id == $user->id ? Order::penalty($order) : 0;

            $partner = $order->partner;

            if ($partner) {
                $partner->wallet = $user->wallet + $order->commission - $penalty;
                $partner->save();
            }

            GoogleNotificationToken::bookingStatusNotification($order, 'Booking Cancelled');

            $order->accepted_at        = null;
            $order->cancelled_at       = null;
            $order->completed_at       = null;
            $order->refunded_at        = null;
            $order->modified_at        = null;
            $order->partner_id         = null;
            $order->driver_id          = null;
            $order->partner_product_id = null;
            $order->status             = $order->posted_from == "Customer App" ? 'Booking Pending' : ($order->creator_id == $user->id ? 'Booking Cancelled' : 'Booking Confirmed');
            $order->save();
            if ($partner) {
                OrderPayment::create([
                    'payment_id'       => getPaymentId(),
                    'user_id'          => $partner->id,
                    'payment_order_id' => getOrderId(),
                    'amount'           => $order->commission - $penalty,
                    'status'           => "Captured",
                    'description'      => "Booking cancelled by " . $user->name . "<br>New Wallet Amount: <b>" . ($partner->wallet) . "</b><br>Old Wallet Amount: <b>" . ($partner->wallet + $penalty) . "</b>",
                    'payment_mode'     => 'Partner App',
                    'system_data'      => json_encode($_SERVER),
                    'type'             => 'Wallet',
                    'order_no'         => $order->order_no,
                ]);
            }

            OrderHistory::create([
                'order_id' => $order->id,
                'message'  => 'Booking cancelled by ' . $user->name . '  Phone no:  <a href="tel:' . $user->phone . '">' . $user->phone . '</a>',
            ]);

            $data['wallet'] = auth()->user()->wallet;

            $data['booking'] = new OrderResource($order);

            GoogleNotificationToken::bookingStatusNotification($order);

            return $this->success($data, 'Booking cancelled successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function penalty(Request $request, $id)
    {
        try {

            $user = auth()->user();

            $order = Order::where('id', $id)->where(function ($query) use ($user) {
                $query->where('creator_id', $user->id)->orWhere('partner_id', $user->id);
            })->whereIn('status', ['Booking Confirmed', 'Booking Pending', 'Booking Accepted'])->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            if (in_array($order->status, ['Booking Confirmed', 'Booking Pending'])) {
                $data['penalty'] = "0";
                return $this->success($data, 'Booking penalty will be applied.');
            }

            $date1     = Carbon::now();
            $date2     = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));
            $startDiff = $date2->diffInMinutes($date1, false);

            if ($startDiff > 0 && $order->partner_id == $user->id) {
                return $this->error('Sorry! Trip can not be cancelled after start date & time');
            }

            $data['penalty'] = getPrice($order->partner_id == $user->id ? Order::penalty($order) : 0);

            return $this->success($data, 'Booking penalty will be applied.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function tripStart(Request $request, $id)
    {
        try {
            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted', 'id' => $id])->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            $tripStartDateTime = Carbon::parse($order->start_date->format('Y-m-d') . ' ' . $order->start_time->format('H:i:s'));

            if ($tripStartDateTime->greaterThan(Carbon::now())) {
                return $this->error('Trip cannot be started before start date & time.');
            }

            $order->trip_started_at = now();
            $order->save();
            $data['booking'] = new OrderResource($order);
            GoogleNotificationToken::bookingStatusNotification($order, 'Trip Started');

            return $this->success($data, 'Trip is started.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function tripEnd(Request $request, $id)
    {
        try {
            $user = auth()->user();

            $order = Order::where(['partner_id' => $user->id, 'status' => 'Booking Accepted', 'id' => $id])->first();

            if (! $order) {
                return $this->error('Sorry! Booking not found');
            }

            if (is_null($order->trip_started_at)) {
                return $this->error('Trip has not been started yet.');
            }

            if (! is_null($order->trip_ended_at)) {
                return $this->error('Trip has already been ended.');
            }

            $tripEndDateTime = Carbon::parse($order->end_date->format('Y-m-d') . ' ' . $order->end_time->format('H:i:s'));

            if ($tripEndDateTime->greaterThan(Carbon::now())) {
                return $this->error('Trip cannot be ended before the scheduled end date & time.');
            }

            $order->trip_ended_at = now();
            $order->save();
            $data['booking'] = new OrderResource($order);
            GoogleNotificationToken::bookingStatusNotification($order, 'Trip Ended');
            return $this->success($data, 'Trip is ended.');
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
                        'order_no'         => $order->order_no,
                    ]);
                }
            }

            $data['wallet'] = $wallet;

            $data['booking'] = new OrderResource($order);

            GoogleNotificationToken::bookingStatusNotification($order);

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

    public function review(Request $request, $id)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        try {
            $userId = auth()->id();

            $order = Order::where(['creator_id' => $userId, 'id' => $id])->whereIn('status', ['Booking Accepted', 'Booking Completed'])->first();
            if (! $order) {
                return $this->error("Sorry! You can't add review.");
            }

            $orderReview = OrderReview::where(['user_id' => $userId, 'order_id' => $id])->first();
            if ($orderReview) {
                return $this->error("You've already submitted a review");
            }

            $inputs = [
                'order_id' => $id,
                'user_id'  => $userId,
                'rating'   => $request->rating,
                'comment'  => $request->comment,
                'status'   => 'Active',
            ];

            OrderReview::create($inputs);

            $order = Order::getNewQuery($request, [])->where(['orders.id' => $id])->first();

            if (! $order) {
                return $this->error($this->msg . " details not found.");
            }

            $data['booking'] = new OrderResource($order);

            return $this->success($data, $this->msg . " review saved successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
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
            $message          = $this->msg . " deleted successfully.";
            $data['order_id'] = $id;
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeOffer(Request $request)
    {
        $validated = $request->validate([
            'message_id'   => 'required|string',
            'message'      => 'required|string',
            'type'         => 'required|in:offer,accepted,rejected',
            'recipient_id' => 'required|integer',
            'sender_id'    => 'nullable|integer',
            'sender_name'  => 'nullable|string',
            'booking_id'   => 'required|integer',
        ]);
        try {
            $user  = auth()->user();
            $offer = OrderOffer::where('order_id', $request->booking_id)->where('recipient_id', $request->recipient_id)->where('sender_id', $user->id)->first();
            if ($offer) {
                return $this->error("You have already sent an offer for this booking.");
            }
            $inputs = [
                'message_id'   => $request->message_id,
                'message'      => $request->message,
                'type'         => $request->type,
                'recipient_id' => $request->recipient_id,
                'sender_id'    => $user->id,
                'sender_name'  => $user->name ?? "Guest",
                'order_id'     => $request->booking_id,
            ];
            $data['offer'] = new ChatHistoryResource(OrderOffer::create($inputs));

            return $this->success($data, "Offer saved");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }

    }

    public function indexOffer(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer',
        ]);

        try {
            $userId = auth()->id();

            $data['offers'] = ChatHistoryResource::collection(OrderOffer::where('order_id', $request->booking_id)->where('recipient_id', $userId)->orderBy('created_at', 'asc')->get());

            return $this->success($data, "Offers history.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function chatSave(Request $request)
    {
        $validated = $request->validate([
            'message_id'   => 'required|string',
            'message'      => 'required|string',
            'type'         => 'required|in:text,share_driver_details,request_for_pay_commission,order_offer,accepted_offer,rejected_offer,edit_commission',
            'recipient_id' => 'required|integer',
            'sender_id'    => 'nullable|integer',
            'sender_name'  => 'nullable|string',
            'order_id'     => 'required|integer',
        ]);
        try {
            $user = auth()->user();
            if (! $user->plan) {
                return $this->error("Sorry! You don't have any active plan.");
            }

            $order = Order::where(['id' => $request->order_id, 'status' => 'Booking Cancelled'])->first();
            if ($order) {
                return $this->error("Sorry! Booking cancelled.");
            }

            $customData         = [];
            $data['message_id'] = null;
            if ($request->type == 'accepted_offer') {
                $offer = Chat::where('message_id', $request->message)->where('type', 'order_offer')->where('sender_id', $request->recipient_id)->where('order_id', $request->order_id)->first();
                if (! $offer) {
                    return $this->error('Sorry! offer not found.');
                }
                $order = Order::whereIn('status', ['Booking Pending'])->where(['id' => $request->order_id, 'creator_id' => $user->id])->first();

                if (! $order) {
                    return $this->error('Sorry! Booking accepted by other partner');
                }

                $order->partner_id         = $request->recipient_id;
                $order->driver_id          = $offer->custom_data['driver']['id'];
                $order->partner_product_id = $offer->custom_data['vehicle']['id'];
                $order->accepted_at        = Carbon::now();
                $order->status             = 'Booking Accepted';
                $order->subtotal           = $offer->custom_data['offer']['amount'];
                $order->total              = $offer->custom_data['offer']['amount'];
                $order->save();
                $offer->delete();
                $data['chat'] = null;

                if ($order->commission) {
                    $partner          = User::where('id', $order->partner_id)->first();
                    $partner->wallet -= $order->commission;
                    $partner->save();
                    OrderPayment::create([
                        'payment_id'       => getPaymentId(),
                        'user_id'          => $order->partner_id,
                        'payment_order_id' => getOrderId(),
                        'amount'           => -($order->commission ?? 0),
                        'status'           => "Captured",
                        'payment_mode'     => 'Partner App',
                        'description'      => "Booking accepted by " . $user->name . "<br>New Wallet Amount: <b>" . ($partner->wallet) . "</b><br>Old Wallet Amount: <b>" . ($partner->wallet + $order->commission) . "</b>",
                        'system_data'      => json_encode($_SERVER),
                        'type'             => 'Wallet',
                        'order_no'         => $order->order_no,
                    ]);
                    GoogleNotificationToken::bookingStatusNotification($order);
                }
                return $this->success($data, 'Offer accepted successfully.');
            }
            if ($request->type == 'rejected_offer') {
                Chat::where('message_id', $request->message)->where('type', 'order_offer')->where('sender_id', $request->recipient_id)->where('order_id', $request->order_id)->delete();
                $data['chat'] = null;
                return $this->success($data, 'Offer rejected successfully.');
            }
            if ($request->type == 'share_driver_details' || $request->type == 'order_offer') {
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

                $customData['images'] = [
                    'front_image'           => $partnerProduct->getImage('front_image', 'x600'),
                    'back_image'            => $partnerProduct->getImage('back_image', 'x600'),
                    'driver_image'          => $driver->getImage('image', 'x600'),
                    'driving_license_image' => $driver->getImage('driving_license_image', 'x600'),
                ];

                $customData['driver'] = [
                    'id'      => $driver->id,
                    'name'    => $driver->name,
                    'phone'   => $driver->phone,
                    'license' => $driver->driving_license_number,
                    'rating'  => '5',
                    'orders'  => Order::where(['driver_id' => $driver->id, 'status' => 'Booking Completed'])->count(),
                ];

                $customData['vehicle'] = [
                    'id'     => $partnerProduct->id,
                    'name'   => $partnerProduct->name ?? "--",
                    'number' => $partnerProduct->vehicle_no ?? "--",
                    'type'   => $partnerProduct->type ?? "--",
                ];

                $customData['offer'] = null;

                if ($request->type == 'share_driver_details') {
                    GoogleNotificationToken::bookingStatusNotification(Order::where('id', $request->order_id)->first(), 'Driver Details Shared', $request->recipient_id);
                }

                // $customData = [
                //     [
                //         ['type' => 'image', 'label' => $partnerProduct->getImage('front_image', 'x600')],
                //         ['type' => 'image', 'label' => $partnerProduct->getImage('back_image', 'x600')],
                //         ['type' => 'image', 'label' => $driver->getImage('image', 'x600')],
                //         ['type' => 'image', 'label' => $driver->getImage('driving_license_image', 'x600')],
                //         ['type' => 'text', 'label' => 'Driver Name: ' . $driver->name],
                //         ['type' => 'text', 'label' => 'License: ' . $driver->driving_license_number],
                //         ['type' => 'text', 'label' => 'Vehicle No: ' . $driver->vehicle_no ?? '--'],
                //         ['type' => 'text', 'label' => 'Type: ' . $driver->type ?? '--'],
                //     ],
                // ];
            }

            if ($request->type == 'request_for_pay_commission' || $request->type == 'edit_commission') {
                $order = Order::whereIn('status', ['Booking Confirmed'])->where(['creator_id' => $user->id, 'id' => $request->order_id])->first();
                if (! $order) {
                    return $this->error("Sorry! Booking can not update.");
                }
                $order->total      = $request->total;
                $order->commission = $request->commission;
                $order->save();
                GoogleNotificationToken::bookingStatusNotification($order, 'Payment Link', $request->recipient_id);
            }

            if ($request->type == 'order_offer') {
                $order = Order::whereIn('status', ['Booking Pending'])->where(['creator_id' => $request->recipient_id, 'id' => $request->order_id])->first();
                if (! $order) {
                    return $this->error("Sorry! Booking not found.");
                }
                $customData['offer'] = [
                    'amount_text' => getPrice($request->total),
                    'amount'      => $request->total,
                    'trip_start'  => $order->start_date->format('M d, Y') . ' ' . $order->start_time->format('h:i A'),
                ];
                GoogleNotificationToken::bookingStatusNotification($order, 'Booking Offer', $request->recipient_id);
            }

            $inputs = [
                'message_id'   => $request->message_id,
                'message'      => $request->message,
                'type'         => $request->type,
                'recipient_id' => $request->recipient_id,
                'sender_id'    => $user->id,
                'sender_name'  => $user->name ?? "Guest",
                'order_id'     => $request->order_id,
                'custom_data'  => count($customData) ? $customData : null,
                // 'is_sent'      => true,
                // 'is_delivered' => true,
                // 'is_read'      => true,
            ];
            $data['chat'] = new ChatHistoryResource(Chat::create($inputs));

            GoogleNotificationToken::bookingStatusNotification(Order::where('id', $request->order_id)->first(), 'Chat Message', $request->recipient_id, $request->message);

            return $this->success($data, "Chat saved");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }

    }

    public function chatRead($messageId)
    {
        try {
            $userId = request()->input('user_id'); // Get user_id from request body

            // Optional: Validate that user_id matches the recipient of the message
            $message = Chat::where('message_id', $messageId)->first();

            if (! $message) {
                return $this->error("Message not found.");
            }

            // Update only if user_id matches recipient_id (security check)
            if ($message->recipient_id == $userId) {
                $message->update(['is_read' => true]);
                return $this->success("Chat red successfully.");
            } else {
                return $this->error("Unauthorized to mark this message as read.");
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Get messages by booking ID and user ID.
     */
    public function chatMessages(Request $request)
    {
        $request->validate([
            'order_id'     => 'required|integer',
            'recipient_id' => 'required|integer',
        ]);

        try {
            $userId      = auth()->id();
            $recipientId = $request->recipient_id;

            // $order = Order::getNewQuery($request, [])->where(['orders.id' => $request->order_id])->first();

            // if (! $order) {
            //     return $this->error($this->msg . " details not found.");
            // }

            // $data['booking']  = new OrderResource($order);
            if ($recipientId) {
                $data['messages'] = ChatHistoryResource::collection(Chat::where('order_id', $request->order_id)
                        ->where(function ($q) use ($userId, $recipientId) {
                            $q->where(function ($q2) use ($userId, $recipientId) {
                                $q2->where('sender_id', $userId)
                                    ->where('recipient_id', $recipientId);
                            })->orWhere(function ($q2) use ($userId, $recipientId) {
                                $q2->where('sender_id', $recipientId)
                                    ->where('recipient_id', $userId);
                            });
                        })
                        ->orderBy('created_at', 'asc')
                        ->get());
            } else {
                $data['messages'] = ChatHistoryResource::collection(Chat::where('order_id', $request->order_id)->where('recipient_id', $userId)->where('type', 'order_offer')
                        ->orderBy('created_at', 'asc')
                        ->get());
            }

            return $this->success($data, "Chat history.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function chatListing1(Request $request)
    {
        $request->validate([
            'list_type' => 'required|in:1,2,3', // 1: posted, 2: accept, 3: support
        ]);
        try {
            $userId = auth()->id();

            switch ($request->list_type) {
                case 1:
                    $chat = DB::table('chats as m')
                        ->selectRaw("
                            IF(m.sender_id = ?, m.recipient_id, m.sender_id) as other_user_id,
                            m.order_id,
                            MAX(m.created_at) as last_time,
                            (SELECT m2.message FROM chats m2
                                WHERE m2.order_id = m.order_id
                                AND (
                                    (m2.sender_id = ? AND m2.recipient_id = other_user_id) OR
                                    (m2.sender_id = other_user_id AND m2.recipient_id = ?)
                                )
                                ORDER BY m2.created_at DESC LIMIT 1
                            ) as last_message
                        ", [$userId, $userId, $userId])
                        ->join('orders as b', 'b.id', '=', 'm.order_id')
                        ->where(function ($q) use ($userId) {
                            $q->where('m.sender_id', $userId)
                                ->orWhere('m.recipient_id', $userId);
                        })
                        ->where('b.creator_id', $userId)
                        ->groupBy('m.order_id', 'other_user_id')
                        ->orderByDesc('last_time')
                        ->get();
                    $chat = $this->attachUserInfo($chat);
                    break;
                case 2:
                    $chat = DB::table('chats as m')
                        ->selectRaw("
                        IF(m.sender_id = ?, m.recipient_id, m.sender_id) as other_user_id,
                        m.order_id,
                        MAX(m.created_at) as last_time,
                        (SELECT m2.message FROM chats m2
                            WHERE m2.order_id = m.order_id
                            AND (
                                (m2.sender_id = ? AND m2.recipient_id = other_user_id) OR
                                (m2.sender_id = other_user_id AND m2.recipient_id = ?)
                            )
                            ORDER BY m2.created_at DESC LIMIT 1
                        ) as last_message
                    ", [$userId, $userId, $userId])
                        ->join('orders as b', 'b.id', '=', 'm.order_id')
                        ->where(function ($q) use ($userId) {
                            $q->where('m.sender_id', $userId)
                                ->orWhere('m.recipient_id', $userId);
                        })
                        ->where('b.creator_id', '!=', $userId)
                        ->groupBy('m.order_id', 'other_user_id')
                        ->orderByDesc('last_time')
                        ->get();

                    $chat = $this->attachUserInfo($chat);

                    break;
                case 3:
                    $chat = [];
                    break;

                default:
                    $chat = [];
                    break;
            }
            $data['chat']    = $chat ?? [];
            $data['hasData'] = true;
            return $this->success($data, "Chat list");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function chatListing(Request $request)
    {
        $request->validate([
            'list_type' => 'required|in:1,2,3', // 1: posted, 2: accept, 3: support
        ]);
        try {
            $userId = auth()->id();

            switch ($request->list_type) {
                case 1:
                    $chat = DB::table('chats as m')
                        ->selectRaw("
                        IF(m.sender_id = ?, m.recipient_id, m.sender_id) as other_user_id,
                        m.order_id,
                        MAX(m.created_at) as last_time,
                        (SELECT m2.message FROM chats m2
                            WHERE m2.order_id = m.order_id
                            AND (
                                (m2.sender_id = ? AND m2.recipient_id = other_user_id) OR
                                (m2.sender_id = other_user_id AND m2.recipient_id = ?)
                            )
                            ORDER BY m2.created_at DESC LIMIT 1
                        ) as last_message,
                        (SELECT COUNT(*) FROM chats m3
                            WHERE m3.order_id = m.order_id
                            AND m3.recipient_id = ?
                            AND m3.sender_id = other_user_id
                            AND (m3.is_read = 0 OR m3.is_read IS NULL)
                        ) as unread_count
                    ", [$userId, $userId, $userId, $userId])
                        ->join('orders as b', 'b.id', '=', 'm.order_id')
                        ->where(function ($q) use ($userId) {
                            $q->where('m.sender_id', $userId)
                                ->orWhere('m.recipient_id', $userId);
                        })
                        ->where('b.creator_id', $userId)
                        ->groupBy('m.order_id', 'other_user_id')
                        ->orderByDesc('last_time')
                        ->get();
                    $chat = $this->attachUserInfo($chat);
                    break;
                case 2:
                    $chat = DB::table('chats as m')
                        ->selectRaw("
                        IF(m.sender_id = ?, m.recipient_id, m.sender_id) as other_user_id,
                        m.order_id,
                        MAX(m.created_at) as last_time,
                        (SELECT m2.message FROM chats m2
                            WHERE m2.order_id = m.order_id
                            AND (
                                (m2.sender_id = ? AND m2.recipient_id = other_user_id) OR
                                (m2.sender_id = other_user_id AND m2.recipient_id = ?)
                            )
                            ORDER BY m2.created_at DESC LIMIT 1
                        ) as last_message,
                        (SELECT COUNT(*) FROM chats m3
                            WHERE m3.order_id = m.order_id
                            AND m3.recipient_id = ?
                            AND m3.sender_id = other_user_id
                            AND (m3.is_read = 0 OR m3.is_read IS NULL)
                        ) as unread_count
                    ", [$userId, $userId, $userId, $userId])
                        ->join('orders as b', 'b.id', '=', 'm.order_id')
                        ->where(function ($q) use ($userId) {
                            $q->where('m.sender_id', $userId)
                                ->orWhere('m.recipient_id', $userId);
                        })
                        ->where('b.creator_id', '!=', $userId)
                        ->groupBy('m.order_id', 'other_user_id')
                        ->orderByDesc('last_time')
                        ->get();

                    $chat = $this->attachUserInfo($chat);

                    break;
                case 3:
                    $chat = [];
                    break;

                default:
                    $chat = [];
                    break;
            }
            $data['chat']    = $chat ?? [];
            $data['hasData'] = true;
            return $this->success($data, "Chat list");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    private function attachUserInfo($chats)
    {
        return $chats->map(function ($chat) {
            $order                 = Order::select(['creator_id', 'is_profile_hide', 'order_no'])->where('id', $chat->order_id)->orderBy('id', 'desc')->first();
            $user                  = User::select('name', 'id', 'phone')->where('id', $chat->other_user_id)->first();
            $chat->id              = $chat->order_id . '_' . $chat->other_user_id;
            $chat->order_number    = $order->order_no;
            $chat->other_user_name = (
                $order &&
                $order->creator_id === $chat->other_user_id &&
                (bool) $order->is_profile_hide
            )
                ? 'xxxxxxxxx'
                : $user->name;
            $chat->other_user_pic = $order->is_profile_hide ? asset('app/img/lock-profile.png') : ($user ? $user->getImage('image', 'x600') : null);
            $chat->last_time      = Carbon::parse($chat->last_time)
                ->diffForHumans(null, true);
            $chat->other_user_phone = $user->phone ?? '';
            return $chat;
        });
    }

}
