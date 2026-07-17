<?php
namespace App\Http\Controllers\Admin;

use App\Exports\OrderExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\OrderResource;
use App\Imports\OrderImport;
use App\Models\Collection;
use App\Models\GoogleNotificationToken;
use App\Models\Order;
use App\Models\Package;
use App\Models\Product;
use App\Models\ServiceCity;
use App\Models\User;
use Carbon\Carbon;
use Excel;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;
    public $segment;

    public function __construct()
    {
        $this->segment = request()->segment(1);

        if ($this->segment == "partner-orders") {
            $this->sn  = "Partner Booking";
            $this->pn  = "Partner Bookings";
            $this->rpn = "partner-orders";
        } elseif ($this->segment == "easycab-orders") {
            $this->sn  = "EasyCab Booking";
            $this->pn  = "EasyCab Bookings";
            $this->rpn = "easycab-orders";
        } else {
            $this->sn  = "Booking";
            $this->pn  = "Bookings";
            $this->rpn = "orders";
        }

        $this->itm  = "order";
        $this->itms = "orders";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            // if ($request->test) {
            //     foreach (Order::whereNull('customer_billing')->get() as $item) {
            //         $item->customer_billing = (object) [
            //             'payment_mode' => $item->payment_mode,
            //             'subtotal' => $item->subtotal,
            //             'gst_charge' => $item->gst_charge,
            //             'gst_amount' => $item->gst_amount,
            //             'discount' => $item->discount,
            //             'coupon_discount' => $item->coupon_discount,
            //             'total' => $item->total,
            //             'paid_amount' => $item->paid_amount,
            //             'due_amount' => $item->due_amount,
            //         ];
            //         $item->save();
            //     }
            //     dd("dffd");
            // }
            $data['tnm']            = $this->pn;
            $data['btnm']           = $this->sn;
            $data['rnm']            = $this->rpn;
            $conditions['order_by'] = 1;

            $data[$this->itms] = Order::getQuery($request);

            if ($this->rpn == "partner-orders") {
                $data[$this->itms]->where('orders.posted_from', "Partner App");
            } elseif ($this->rpn == "easycab-orders") {
                $data[$this->itms]->where('orders.posted_from', "EasyCab");
            } else {
                $data[$this->itms]->whereIn('orders.posted_from', ['Website', 'Admin Panel', 'Customer App']);
            }

            $data[$this->itms] = $data[$this->itms]->orderBy('orders.id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

            $data['totalRecords'] = Order::getQuery($request, $conditions)->count();
            if (request()->ajax() && $request->ax) {
                return view('admin.orders.pagination', $data)->render();
            } else {
                return view('admin.orders.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $cIds        = [1, 2, 3];
        if ($this->rpn == "partner-orders") {
            $data['products'] = Product::where(['status' => 'Active'])
                ->whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                ->orderBy('position', 'asc')
                ->limit(10)
                ->get();
        } else {
            $data['products'] = Product::where(['status' => 'Active'])->orderBy('name', 'asc')->get();
        }

        $data['tripTypes'] = Collection::where(['status' => 'Active'])
            ->whereIn('id', $cIds)
            ->orderByRaw('FIELD(id , ' . implode(',', $cIds) . ') ASC')
            ->get();
        $data['localPackages'] = Package::where(['status' => 'Active', 'type' => $this->rpn == "partner-orders" ? 'Partner App' : 'Local Package'])->orderBy('position', 'ASC')->get();

        $data['cities'] = ServiceCity::where(['status' => 'Active'])
            ->orderBy('name', 'ASC')
            ->get();

        $data['partners'] = User::select('id', 'name', 'phone')->whereNotNull('aadhar_card_number')->whereHasRole(['partner'])
            ->orderBy('name', 'ASC')
            ->get();

        return view('admin.orders.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'payment_mode' => 'required|in:Online,Offline',
            'type'         => 'required|in:One Way Trip,Round Trip,Local / Rental Trip,Airport Transfer',
            'pid'          => 'nullable|numeric',
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|numeric',
            'phone_code'   => 'required|numeric',
            'phone'        => 'required|numeric',
            'pickup'       => 'required|string',
            'start_date'   => 'required|string',
            'start_time'   => 'required|string',
            'status'       => 'required|in:Booking Pending,Booking Confirmed,Booking Cancelled,Booking Refunded,Booking Accepted',
        ];

        if (in_array($request->type, ['One Way Trip', 'Round Trip', 'Airport Transfer'])) {
            $rules['drop'] = 'required|string';
        }

        if (in_array($request->type, ['Local / Rental Trip', 'Round Trip'])) {
            $rules['end_date'] = 'required|string';
            $rules['end_time'] = 'required|string';
        }

        if ($request->type == 'Local / Rental Trip') {
            $rules['city_id']    = 'required|numeric|string';
            $rules['package_id'] = 'required|numeric|string';
        }

        $request->validate($rules);

        try {
            $product = Product::select('id', 'name', 'description')->where(['id' => $request->product_id, 'status' => 'Active'])->first();

            if (! $product) {
                return $this->error("Sorry! Product not found.");
            }
            if (! $request->id) {
                $user = getUser($request);
            }

            if ($request->type == 'Local / Rental Trip') {
                $city = ServiceCity::select('name')->where(['id' => $request->city_id, 'status' => 'Active'])->first();
                if (! $city) {
                    return $this->error("Sorry! City not found.");
                }

                $package = Package::select('id', 'total_kms', 'total_hours', 'name')->where(['type' => 'Local Package', 'id' => $request->package_id, 'status' => 'Active'])->first();

                if (! $package) {
                    return $this->error("Sorry! Package not found.");
                }
            }

            $subtotal        = $request->subtotal;
            $paid_amount     = $request->paid_amount ?? 0;
            $discount        = $request->discount;
            $coupon_discount = $request->coupon_discount;
            $total           = $subtotal - $discount - $coupon_discount;

            if ($request->gst) {
                $gst_amount  = gstAmount($total);
                $total      += $gst_amount;
            } else {
                $gst_amount = null;
            }

            $due_amount = $total - $request->paid_amount;
            $inputs     = [
                'name'                  => $request->name,
                'email'                 => $request->email,
                'phone_code'            => $request->phone_code,
                'phone'                 => $request->phone,
                'type'                  => $request->type,
                'pickup'                => $request->pickup,
                'plat'                  => $request->plat,
                'plng'                  => $request->plng,
                'drop'                  => $request->drop ? (object) json_decode($request->drop) : null,
                'source_url'            => $request->source_url,
                'package'               => @$request->package,
                'city'                  => @$request->city,
                'product_name'          => $product->name,
                'description'           => $product->description,
                'toll'                  => $request->toll,
                'tax'                   => $request->tax,
                'driver_allowance'      => $request->driver_allowance,
                'night_charges'         => $request->night_charges,
                'parking'               => $request->parking,
                'extra_per_km'          => $request->extra_per_km,
                'distance'              => $request->distance,
                'note'                  => $request->note,
                'subtotal'              => $subtotal,
                'discount'              => $discount,
                'coupon_discount'       => $coupon_discount,
                'coupon_code'           => $request->coupon_code,
                'commission'            => $request->commission,
                'total'                 => $total,
                'paid_amount'           => $paid_amount,
                'due_amount'            => $due_amount,
                'gst_charge'            => $request->gst ? config('company.gst_charge') : null,
                'gst_amount'            => $gst_amount,
                'total_seats'           => $request->total_seats,
                'cancellation'          => $request->cancellation,
                'image'                 => $product->getImage('images', 'x200'),
                'product_id'            => $product->id,
                'city_id'               => @$request->city_id,
                'partner_id'            => $request->partner_id,
                'driver_id'             => $request->driver_id,
                'partner_product_id'    => $request->partner_product_id,
                'package_id'            => @$request->package_id,
                'status'                => $request->status,
                'payment_mode'          => $request->payment_mode,
                'payment_confirmed'     => $request->payment_confirmed,
                'show_in_app'           => $request->show_in_app,
                'rewards'               => $request->rewards,
                'mail_sent'             => null,
                'firebase_notification' => null,
            ];

            $startDateTime = Carbon::parse($request->start_date . ' ' . $request->start_time);

            $inputs['start_date'] = $startDateTime->format('Y-m-d');
            $inputs['start_time'] = $startDateTime->format('H:i');

            if ($request->type == "Round Trip") {
                $endDateTime        = Carbon::parse($request->end_date . ' ' . $request->end_time);
                $inputs['end_date'] = $endDateTime->format('Y-m-d');
                $inputs['end_time'] = $endDateTime->format('H:i');
            }

            if (in_array($request->type, ['One Way Trip', 'Airport Transfer'])) {
                $inputs['end_date'] = $request->start_date;
                $inputs['end_time'] = '23:59';
            }

            $endDateTime = Carbon::parse($request->end_date . ' ' . $request->end_time);

            if ($request->type == 'Local / Rental Trip') {
                $inputs['city']    = $city->name;
                $inputs['package'] = $package->name;

                $endDateTime = $startDateTime->addHours($package->total_hours);

                $inputs['end_date'] = $endDateTime->format('Y-m-d');
                $inputs['end_time'] = $endDateTime->format('H:i');
            }

            if (! $request->id) {
                $inputs['order_no']    = getOrderNo($this->segment == "partner-orders" ? true : false);
                $inputs['invoice_no']  = getInvoiceNo();
                $inputs['user_id']     = $user->id;
                $inputs['creator_id']  = auth()->id();
                $inputs['posted_from'] = $this->segment == "partner-orders" ? "Partner App" : "Admin Panel";
            }

            $order = Order::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );

            if (! $request->id) {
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
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($order->getMedia('image')->count()) {
                    $order->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $order->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $order->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            // if (in_array($order->status, ['Booking Confirmed'])) {
            //     GoogleNotificationToken::bookingConfirmed($order);
            // } else {
            GoogleNotificationToken::bookingStatusNotification($order);
            // }
            $orderResource = new OrderResource($order);
            $data['order'] = $orderResource->toArray(request());

            return $this->success($data, $this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {
        $order = Order::where('id', $id)->first();
        // if (request()->get('test')) {
        //     $status = GoogleNotificationToken::bookingStatusNotificationTest($order, 'Booking Accepted');
        //     if ($status) {
        //         dd($status);
        //     } else {
        //         dd("send");
        //     }
        // }
        $data['order']    = $order;
        $data[$this->itm] = $order;
        $data['tnm']      = strtolower($this->sn);
        $data['rnm']      = $this->rpn;
        $cIds             = [1, 2, 3, 4];

        if ($this->rpn == "partner-orders") {
            $data['products'] = Product::where(['status' => 'Active'])
                ->whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                ->orderBy('position', 'asc')
                ->limit(10)
                ->get();
        } else {
            $data['products'] = Product::where(['status' => 'Active'])->orderBy('name', 'asc')->get();
        }

        $data['tripTypes'] = Collection::where(['status' => 'Active'])
            ->whereIn('id', $cIds)
            ->orderByRaw('FIELD(id , ' . implode(',', $cIds) . ') ASC')
            ->get();

        $data['localPackages'] = Package::where(['status' => 'Active', 'type' => $this->rpn == "partner-orders" ? 'Partner App' : 'Local Package'])->orderBy('position', 'ASC')->get();

        $data['cities'] = ServiceCity::where(['status' => 'Active'])
            ->orderBy('name', 'ASC')
            ->get();
        $data['partners'] = User::select('id', 'name', 'phone')->whereNotNull('name')->whereHasRole(['partner'])
            ->orderBy('name', 'ASC')
            ->get();

        if ($order->partner_id) {
            $data['partnerProducts'] = Product::where(['user_id' => $order->partner_id, 'booking' => 'Yes'])->orderBy('name', 'asc')->get();

            $conditions            = [];
            $conditions['user_id'] = $order->partner_id;

            $data['drivers'] = User::getDrivers(new Request(), $conditions)->whereNotNull('name')->get();

        } else {
            $data['drivers'] = $data['partnerProducts'] = collect();
        }

        return view('admin.orders.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $orders = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($orders->count()) {
                $data[$this->itms] = $orders;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.orders.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            Order::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $orders = Order::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($orders->count()) {
                foreach ($orders as $key => $order) {
                    $order->update([
                        'id'       => $order->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $orders = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($orders->count()) {
                return Excel::download(new OrderExport($orders), 'Orders-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);
        try {
            Excel::import(new OrderImport(), request()->file('file'));
            return $this->successMessage($this->pn . ' file imported successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'    => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $order = Order::find($request->id);
            if ($order) {
                if ($order->getMedia($request->media)->count()) {
                    $order->clearMediaCollection($request->media);
                }
                return $this->successMessage('Sorry! Image deleted successfully.');
            } else {
                return $this->error('Sorry! Something went wrong.');
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $orders = Order::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($orders->get() as $order) {
                        if ($order->getMedia('image')->count()) {
                            $order->clearMediaCollection('image');
                        }
                    }
                    $orders->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $orders->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $orders->update(['status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function driversCars(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|numeric',
        ]);
        try {
            $conditions['user_id'] = $request->partner_id;
            $data['drivers']       = User::getDrivers($request, $conditions)->orderBy('name', 'asc')->get();

            $data['cars'] = Product::select('id', 'name', 'vehicle_no')->where(['user_id' => $request->partner_id, 'booking' => 'Yes'])->orderBy('name', 'asc')->get();

            return $this->success($data, 'Drivers & Cars listing.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
