<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderProduct;
use App\Models\OrderDeliveryAddress;
use App\Http\Resources\Api\V1\OrderResource;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;
use DB;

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
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $user = auth()->user();

            $orders = Order::query();

            if (!empty($request->search)) {
                $orders->where(DB::raw("CONCAT(order_no)"), 'like', '%'.trim($request->search).'%');
            }

            $orders = $orders->where('status', '!=', 'Pending')->where('user_id', $user->id)->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : env('LIMIT'));

            $data['orders'] = OrderResource::collection($orders);
            $data['page'] = $request->page;

            $message = $this->msg."s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'gst_billing' => 'required|in:Yes,No',
            'payment_mode' => 'required|in:Cash,Cheque,NEFT',
        ]);

        try {
            $user = auth()->user();

            if (!$user->shop) {
                return $this->error('Sorry! Shop details not found.');
            }

            $cart = Cart::whereHas('product')->where('user_id', $user->id)->orderBy('id', 'asc')->get();

            if (!$cart->count()) {
                return $this->error('Sorry! Cart is empty.');
            }

            if ($cart->sum('subtotal') < 5000) {
                return $this->error('Sorry! Order minimum amount is Rs. 5000');
            }

            if ($cart->count()) {
                $subtotal = 0;
                foreach ($cart as $item) {
                    $subtotal = $item->product->mrp * $item->qty;
                }
            } else {
                $subtotal = 0;
            }

            $discount = $subtotal - $cart->sum('subtotal');

            $delivery_charges = env('DELIVERY_CHARGES');

            $total = $cart->sum('subtotal') + env('DELIVERY_CHARGES');

            $id = DB::table('order_numbers')->insertGetId(['id' => null]);
            DB::table('order_numbers')->where('id', '<', $id)->delete();

            $order_no = date('Y') . str_pad($id, 8, "0", STR_PAD_LEFT);

            $invoice_no = date('Y') . str_pad($id, 8, "0", STR_PAD_LEFT);

            $order = Order::create([
                'order_no' => $order_no,
                'invoice_no' => $invoice_no,
                'user_id' => $user->id,
                'delivery_charge' => $delivery_charges,
                'coupon' => "",
                'coupon_discount' => 0,
                'extra_discount' => 0,
                'payment_id' => 0,
                'shipping_by' => "",
                'shipping_no' => "",
                'vehicle_no' => "",
                'distance' => "",
                'irn_no' => "",
                'order_discount' => $discount,
                'payable_amount' => $total,
                'total_amount' => $total,
                'payment_mode' => $request->payment_mode,
                'transaction_mode' => 'Cash On Delivery',
                'status' => 'Placed',
                'gst_billing' => $request->gst_billing,
                'sales_man' => $user->shop->sales_man
            ]);

            if (!$order) {
                return $this->error($this->msg." can\'t place.");
            }

            OrderDeliveryAddress::create([
                'order_id' =>  $order->id,
                'user_id' =>  $user->id,
                'name' => $user->shop->name,
                'address' => $user->shop->address,
                'gst_number' => $user->shop->gst_number,
                'state_id' => $user->shop->state_id,
                'city' => $user->shop->city,
                'pin_code' => $user->shop->pin_code,
                'bill_address' => $user->shop->address,
                'bill_state_id' => $user->shop->state_id,
                'bill_city' => $user->shop->city,
                'bill_pin_code' => $user->shop->pin_code,
            ]);

            foreach ($cart as $item) {
                $orderItem = OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'title' => $item->product->title,
                    'hsn' => $item->product->hsn,
                    'gst_charge' => $item->product->gst_charge,
                    'cess' => $item->product->cess,
                    'sku' => $item->product->sku,
                    'mrp' => $item->product->mrp,
                    'discount' => $item->product->mrp - $item->product->price,
                    'price' => $item->product->price,
                    'sub_total' => $item->product->price * $item->qty,
                    'quantity' => $item->qty,
                    'selection_type' => $item->product->selection_type,
                ]);
            }

            $this->sendSms($order);

            $data['order'] = new OrderResource($order);

            $message = $this->msg." placed successfully.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $user = auth()->user();

            $order = Order::where(['user_id' => $user->id, 'id' => $id])->where('status', '!=', 'Pending')->first();

            if (!$order) {
                return $this->error($this->msg." details not found.");
            }

            $data['order'] = new OrderResource($order);

            $message = $this->msg." found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function sendSms($order)
    {
        // $message = urlencode("Thank you for placing your order - ".$order->order_no."\nKARTFD");

        // $client = new \GuzzleHttp\Client();
        // $client->request('GET', env('SMS_API_URL').'?authkey='.env('SMS_KEY').'&mobiles='.$order->user->phone.'&message='.$message.'&sender='.env('SENDER_ID').'&route='.env('SMS_ROUTE_TR').'&Template_ID=1507167039396046679');


        // $message = urlencode("New order placed - ".$order->order_no."\nKARTFD\n".$order->user->name);

        // $client = new \GuzzleHttp\Client();
        // $client->request('GET', env('SMS_API_URL').'?authkey='.env('SMS_KEY').'&mobiles=9953677947,8847464206,8847464206,9870404502&message='.$message.'&sender='.env('SENDER_ID').'&route='.env('SMS_ROUTE_TR').'&Template_ID=1507167039410245504');
    }
}