<?php

namespace App\Http\Controllers\Api\External\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V1\OrderResource;
use App\Http\Resources\Api\Partner\V1\ProductResource;
use App\Http\Resources\Api\Partner\V1\UserResource;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Package;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Hash;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->header('Authorization') != "2y$12nEUUd5WkkapMSpNxniLYvO3KxWvKjfyC40mCGkvi5Pmj0r5Jr0ye") {
            return $this->error('Sorry! Access denied.');
        }

        $rules = [
            // 'type' => 'required|in:One Way Trip,Round Trip,Local / Rental Trip,Airport Transfer',
            'type' => 'required|in:One Way Trip,Round Trip,Airport Transfer',
            'pickup' => 'required|string',
            'plat' => 'required|string',
            'plng' => 'required|string',
            'drop' => 'required|string',
            'dlat' => 'required|string',
            'dlng' => 'required|string',
            'start_date' => 'required|string',
            'start_time' => 'required|string',
        ];

        // if (in_array($request->type, ['One Way Trip','Round Trip','Airport Transfer'])) {
        //     $rules['drop'] = 'required|string';
        // }

        if ($request->type == 'Round Trip') {
            $rules['end_date'] = 'required|string';
            $rules['end_time'] = 'required|string';
        } else {
            $request->end_date = $request->start_date;
            $request->end_time = '23:59';
        }

        if ($request->type == 'Local / Rental Trip') {
            $rules['city_id'] = 'required|numeric|string';
            $rules['package_id'] = 'required|numeric|string';
        }

        $request->validate($rules);

        try {
            $conditions = [];
            switch ($request->type) {
                case 'One Way Trip':
                    $request->trip = 1;
                    break;
                case 'Round Trip':
                    $request->trip = 2;
                    break;
                case 'Local / Rental Trip':
                    $request->trip = 3;
                    break;
                case 'Airport Transfer':
                    $request->trip = 4;
                    break;
                default:
                    $request->trip = 0;
                    break;
            }
            $conditions['collections'] = [$request->trip];

            $request->drop = json_encode([['drop' => $request->drop, 'dlat' => $request->dlat, 'dlng' => $request->dlng]]);

            // if ($request->trip == 3) {
            //     $conditions['packages'] = [$request->package_id];
            // }

            $conditions['order_by'] = 1;
            // return Product::getListingQuery($request, $conditions)->toRawSql();

            $products = Product::getListingQuery($request, $conditions)->get();
            if (!$products->count()) {
                return $this->error('Sorry! Cab not found.');
            }

            $cabsFareData = getCabsFareData1($request, $products, true);

            $data['cabs'] = $cabsFareData['cabs'];

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }


    public function store(Request $request)
    {

        if ($request->header('Authorization') != "2y$12nEUUd5WkkapMSpNxniLYvO3KxWvKjfyC40mCGkvi5Pmj0r5Jr0ye") {
            return $this->error('Sorry! Access denied.');
        }

        $rules = [
             // 'type' => 'required|in:One Way Trip,Round Trip,Local / Rental Trip,Airport Transfer',
            'type' => 'required|in:One Way Trip,Round Trip,Airport Transfer',
            'pickup' => 'required|string',
            'plat' => 'required|string',
            'plng' => 'required|string',
            'drop' => 'required|string',
            'dlat' => 'required|string',
            'dlng' => 'required|string',
            'start_date' => 'required|string',
            'start_time' => 'required|string',
            'cab_id' => 'required|numeric',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|numeric',
            'phone_code' => 'required|numeric',
            'phone' => 'required|numeric',
        ];

        // if (in_array($request->type, ['One Way Trip','Round Trip','Airport Transfer'])) {
        //     $rules['drop'] = 'required|string';
        // }

        if ($request->type == 'Round Trip') {
            $rules['end_date'] = 'required|string';
            $rules['end_time'] = 'required|string';
        } else {
            $request->end_date = $request->start_date;
            $request->end_time = '23:59';
        }

        if ($request->type == 'Local / Rental Trip') {
            $rules['city_id'] = 'required|numeric|string';
            $rules['package_id'] = 'required|numeric|string';
        }

        $request->validate($rules);

        try {

            $conditions = [];

            switch ($request->type) {
                case 'One Way Trip':
                    $request->trip = 1;
                    break;
                case 'Round Trip':
                    $request->trip = 2;
                    break;
                case 'Local / Rental Trip':
                    $request->trip = 3;
                    break;
                case 'Airport Transfer':
                    $request->trip = 4;
                    break;
                default:
                    $request->trip = 0;
                    break;
            }

            $conditions['collections'] = [$request->trip];
            // if ($request->trip == 3) {
            //     $conditions['packages'] = [$request->package_id];
            // }

            // if ($request->pid) {
            //     $conditions['packages'] = [$request->pid];
            // }

            $request->drop = json_encode([['drop' => $request->drop, 'dlat' => $request->dlat, 'dlng' => $request->dlng]]);

            $conditions['order_by'] = 1;
            $products = Product::getListingQuery($request, $conditions)->where('products.id', $request->cab_id)->get();

            if (!$products->count()) {
                return $this->error('Sorry! Cab not found.');
            }

            $cabsFareData = getCabsFareData1($request, $products, true);
            $inputs = $cabsFareData['inputs'];
            $product = $cabsFareData['cabs']->first();

            $request->booking_url = null;
            $paymentMode = "Offline";
            $paymentConfirmed = "Pay Later";
            $status = "Booking Confirmed";

            $user = getUser($request);

            $order = Order::create([
                'order_no' => getOrderNo(),
                'invoice_no' => getInvoiceNo(),
                'booking_url' => $request->booking_url,
                'name' => $request->name,
                'email' => $request->email,
                'phone_code' => $request->phone_code,
                'phone' => $request->phone,
                'type' => $inputs->type,
                'pickup' => $inputs->pickup,
                'plat' => $inputs->plat,
                'plng' => $inputs->plng,
                'drop' => (object) @$inputs->drop,
                'start_date' => $inputs->start_date,
                'start_time' => $inputs->start_time,
                'end_date' => $inputs->end_date,
                'end_time' => $inputs->end_time,
                'total_days' => $inputs->days,
                'source_url' => $inputs->source_url,
                'package' => @$inputs->package,
                'city' => @$inputs->city,
                'product_name' => $product->name,
                'terms_and_conditions' => $product->description,
                'toll' => $product->toll,
                'tax' => $product->tax,
                'driver_allowance' => $product->driver_allowance,
                'night_charges' => $product->night_charges,
                'parking' => $product->parking,
                'extra_per_km' => $product->extra_per_km,
                'distance' => $product->distance,
                'subtotal' => $product->mrp,
                'total' => $product->price,
                'paid_amount' => 0,
                'due_amount' => $product->price,
                'total_seats' => $product->total_seats,
                'cancellation' => $product->cancellation,
                'image' => $product->image,
                'user_id' => $user->id,
                'creator_id' => $user->id,
                'product_id' => $product->id,
                'city_id' => @$inputs->city_id,
                'package_id' => @$inputs->package_id,
                'status' => $status,
                'show_in_app' => 'No',
                'payment_mode' => $paymentMode,
                'payment_confirmed' => $paymentConfirmed,
                'posted_from' => 'EasyCab'
            ]);

            $data['booking'] = $order;

            return $this->success($data, "Booking created successfully.");


        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request)
    {

        if ($request->header('Authorization') != "2y$12nEUUd5WkkapMSpNxniLYvO3KxWvKjfyC40mCGkvi5Pmj0r5Jr0ye") {
            return $this->error('Sorry! Access denied.');
        }

        $request->validate([
            'order_no' => 'required|string|max:255',
        ]);

        try {
            $order = Order::where(['order_no' => $request->order_no, 'posted_from' => 'EasyCab'])->first();
            if (!$order) {
                return $this->error('Sorry! Booking not found.');
            }
            $data['order'] = $order;

            return $this->success($data, "Booking found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function cancel(Request $request)
    {

        if ($request->header('Authorization') != "2y$12nEUUd5WkkapMSpNxniLYvO3KxWvKjfyC40mCGkvi5Pmj0r5Jr0ye") {
            return $this->error('Sorry! Access denied.');
        }

        $request->validate([
            'order_no' => 'required|string|max:255',
            'cancelled_by' => 'required|in:Customer,Partner',
            'cancellation_reason' => 'required|string',
        ]);

        try {

            $order = Order::where(['order_no' => $request->order_no, 'posted_from' => 'EasyCab'])->first();
            if (!$order) {
                return $this->error('Sorry! Booking not found.');
            }

            $order->note = 'Cancelled by: '.$request->cancelled_by.' | Reason: '.$request->cancellation_reason;
            $order->status = "Booking Cancelled";
            $order->save();

            return $this->successMessage("Booking cancelled.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }


}