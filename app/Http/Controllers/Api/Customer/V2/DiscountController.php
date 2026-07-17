<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use Illuminate\Http\Request;
use App\Models\Discount;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use DB;
use App\Models\CartDiscount;

class DiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public $msg;

    public function __construct()
    {
        $this->msg = "Discounts";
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

            $discounts = Discount::query();

            if (!empty($request->search)) {
                $discounts->where(DB::raw("CONCAT(code)"), 'like', '%'.trim($request->search).'%');
            }

            if ($request->category_id) {
                $discounts->where('category_id', $request->category_id);
            }

            if ($request->limit) {
                $limit = $request->limit;
            } else {
                $limit = env('ROW_LIMIT');
            }

            $discounts = $discounts->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))
            ->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>=', Carbon::now()->format('Y-m-d H:i:s'))
            ->where(['status' => 'Active', 'show_on_website' => 'Yes'])->get();


            $data['discounts'] = [];
            if ($discounts->count()) {
                foreach ($discounts as $discount) {
                    $label = "Get ";
                    switch ($discount->type) {
                        case 'Percentage':
                            $label .= $discount->value. "% OFF ";
                            if ($discount->has_up_to) {
                                $label .= "upto Rs. ".$discount->up_to;
                            }

                            if ($discount->has_requirements == "Minimum Amount") {
                                $label .= " on minimum amount Rs. ".$discount->requirements_value;
                            } else {
                                $label .= " on minimum quantity Rs. ".$discount->requirements_value;
                            }
                            break;
                        case 'Fixed amount':
                            $label .= "Flat ".$discount->value. " OFF ";
                            if ($discount->has_up_to) {
                                $label .= "upto Rs. ".$discount->up_to;
                            }

                            if ($discount->has_requirements == "Minimum Amount") {
                                $label .= " on minimum amount Rs. ".$discount->requirements_value;
                            } else {
                                $label .= " on minimum quantity Rs. ".$discount->requirements_value;
                            }
                            break;
                        case 'Free Item':
                            if ($discount->product) {
                                $label .= "Free ".$discount->product->name. " ";

                                if ($discount->has_requirements == "Minimum Amount") {
                                    $label .= " on minimum amount Rs. ".$discount->requirements_value;
                                } else {
                                    $label .= " on minimum quantity Rs. ".$discount->requirements_value;
                                }
                            } else {
                                $label = $discount->name;
                            }

                            break;
                        default:
                            $label = $discount->name;
                            break;
                    }
                    $discount->name = $label;
                    $data['discounts'][] = $discount;
                }
            }

            $data['page'] = $request->page;

            $message = $this->msg."s listing.";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }


    /**
         * Store a newly created resource in storage.
         *
         * @param  \Illuminate\Http\Request  $request
         * @return \Illuminate\Http\Response
         */
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ]);

        try {
            $user = auth()->user();

            CartDiscount::where('user_id', $user->id)->delete();
            $discount = Discount::query();

            $discount->where(['code' => $request->code, 'status' => 'Active'])->where(DB::raw("CONCAT(`start_date`,' ', `start_time`)"), '<=', Carbon::now()->format('Y-m-d H:i:s'))->where(DB::raw("CONCAT(`end_date`,' ', `end_time`)"), '>', Carbon::now()->format('Y-m-d H:i:s'));

            if ($request->category_id) {
                $discount->where('category_id', $request->category_id);
            }

            $discount = $discount->first();

            if (empty($discount)) {
                return $this->error("Sorry! You are not eligible for this coupon.");
            }

            if ($discount->has_user_limit && !empty($discount->has_user_limit) && !empty($discount->user_limit)) {
                if ($discount->user_limit <= Order::where(['user_id' => $user->id, 'coupon_code' => $discount->code])->where('status', '!=', 'Pending')->count()) {
                    return $this->error("Sorry! You have already used this coupon code.");
                }
            }

            if ($discount->has_usage_limit && !empty($discount->has_usage_limit) && !empty($discount->usage_limit)) {
                if ($discount->usage_limit <= Order::where(['coupon_code' => $discount->code])->where('status', '!=', 'Pending')->count()) {
                    return $this->error("Sorry! You are not eligible for this coupon.");
                }
            }

            if ($discount->has_eligibility == "Groups") {
                $applied = false;
                $discountRoles = $discount->roleIds->pluck('role_id')->all();
                $userRoles = $user->roles->pluck('role_id')->all();
                if (!empty($discountRoles) && !empty($userRoles)) {
                    foreach ($userRoles as $userRole) {
                        if (in_array($userRole, $discountRoles)) {
                            $applied = true;
                            break;
                        }
                    }
                }
            }

            if ($discount->has_eligibility == "Customers") {
                $applied = false;
                $discountUsers = $discount->userIds->pluck('user_id')->all();
                if (!empty($discountUsers)) {
                    if (in_array($user->id, $discountUsers)) {
                        $applied = true;
                    }
                }
            }

            if ($discount->applied_to == "Collections") {
                // $applied = false;
            }

            if ($discount->applied_to == "Products") {
                // $applied = false;
            }
            $subtotal = Cart::where(['user_id' => $user->id, 'free_item' => 'No'])->sum('subtotal');
            if ($discount->has_requirements == "Minimum Amount") {
                $applied = false;
                if ($subtotal >= $discount->requirements_value) {
                    $applied = true;
                }
            }

            if ($discount->has_requirements == "Minimum Quantity") {
                $applied = false;
                if (Cart::where(['user_id' => $user->id, 'free_item' => 'No'])->sum('quantity') >= $discount->requirements_value) {
                    $applied = true;
                }
            }

            if (!$applied) {
                return $this->error("Sorry! You are not eligible for this coupon.");
            }

            $items = Cart::where('user_id', $user->id)->orderBy('id', 'desc')->get();

            $total = $subtotal = $saving = 0;

            if ($items->count()) {
                foreach ($items as $item) {
                    $item->attributes = json_decode($item->attributes);
                    $mrp = $item->mrp;
                    $price = $item->price;
                    if (!empty($item->attributes)) {
                        foreach ($item->attributes as $attribute) {
                            if ($attribute->type == "variant") {
                                $mrp = $attribute->mrp;
                                $price = $attribute->price;
                            } elseif ($attribute->type == "addon") {
                                $mrp += $attribute->price;
                                $price += $attribute->price;
                            }
                        }
                    }

                    $total += $mrp * $item->quantity;
                    $saving += ($mrp - $price) * $item->quantity;
                    $subtotal += $item->subtotal;
                }
            }

            if ($discount->type == "Free Item") {
                $device_id = "";

                if ($user->phone == "0000000000") {
                    $device_id = $request->header('device-id');

                    if (empty($device_id)) {
                        return $this->error("Sorry! Device Id not found.");
                    }
                }

                $item = Product::where('id', $discount->product_id)->first();
                $cartItem = Cart::where('user_id', $user->id)->first();

                if (!empty($item) && !empty($cartItem)) {
                    if ($item->category_id != $cartItem->category_id) {
                        return $this->error("Sorry! You are not eligible for this coupon.");
                    }
                    Cart::create([
                        'type' =>  'Admin',
                        'user_id' =>  $user->id,
                        'product_id' => $item->id,
                        'category_id' => $item->category_id,
                        'flesh_deal' => $item->flesh_deal,
                        'name' => $item->name,
                        'mrp' => 0,
                        'price' => 0,
                        'weight' => $item->weight,
                        'unit' => $item->unit,
                        'discount_in_percentage' => 0,
                        'quantity' => 1,
                        'image' => $item->image,
                        'subtotal' => 0,
                        'free_item' => 'Yes',
                        'device_id' => $device_id,
                    ]);
                }
                $value = 0;
            } elseif ($discount->type == "Percentage") {
                $value = $subtotal * $discount->value / 100;
            } else {
                $value = $discount->value;
            }

            if ($discount->has_up_to && !empty($discount->has_up_to) && !empty($discount->up_to)) {
                if ($discount->up_to < $value) {
                    $value = $discount->up_to;
                }
            }

            CartDiscount::create([
                'user_id' =>  $user->id,
                'name' => $discount->name,
                'code' => $discount->code,
                'discount' => $value,
            ]);

            return $this->successMessage("Discount applied successfully.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function remove()
    {
        CartDiscount::where(['user_id' => auth()->user()->id])->delete();

        return $this->successMessage("Discount removed successfully.");
    }
}