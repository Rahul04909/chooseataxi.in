<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use Illuminate\Http\Request;
use App\Http\Resources\Api\V1\CartResource;
use App\Http\Resources\Api\V1\ShopResource;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Cart";
    }

    public function index(Request $request)
    {
        try {
            $user = auth()->user();

            $cart = Cart::whereHas('product')->where('user_id', $user->id)->orderBy('id', 'asc')->get();

            if ($cart->count()) {
                $subtotal = 0;
                foreach ($cart as $item) {
                    $subtotal = $item->product->mrp * $item->qty;
                }
            } else {
                $subtotal = 0;
            }

            $data['subtotal']  = $subtotal;

            $data['discount'] = $data['subtotal'] - $cart->sum('subtotal');

            $data['delivery_charges'] = env('DELIVERY_CHARGES');

            $data['total'] = $cart->sum('subtotal') + $data['delivery_charges'];

            $data['items_count'] = $cart->count();

            $data['cart'] = CartResource::collection($cart);


            if ($user->shop) {
                $data['delivery_address'] = new ShopResource($user->shop);
            } else {
                $data['delivery_address'] = null;
            }

            $data['payment_modes'] = ['Cash', 'Cheque', 'NEFT'];

            $data['gst_invoice'] = ['Yes', 'No'];

            $data['page'] = $request->page;

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $fields = [
            'item_id' => 'required|numeric',
            'quantity' => 'required|numeric',
        ];

        $request->validate($fields);

        try {
            $user = auth()->user();

            $product = Product::whereHas('stock')->where(['status' => 'Active', 'id' => $request->item_id])->first();

            if (!$product) {
                return $this->error("Sorry! Item not found.");
            }

            if ($product->stock->quantity < $request->quantity) {
                return $this->error("Sorry! ".$product->stock->quantity." ".$product->product_type." available");
            }

            $inputs = [
                'user_id' =>  $user->id,
                'product_id' => $product->id,
                'name' => $product->title,
                'selection_type' => $product->selection_type,
                'price' => $product->price,
                'qty' => $request->quantity,
                'stock' =>  $product->stock->quantity,
                'image' => $product->avatar,
                'subtotal' => $product->price * $request->quantity,
            ];

            $item = Cart::where(['product_id' => $product->id, 'user_id' => $user->id])->first();

            if (!$item) {
                $item = Cart::create($inputs);
            } else {
                $item->update($inputs);
            }


            $cart = Cart::whereHas('product')->where('user_id', $user->id)->orderBy('id', 'asc')->get();

            $data['item_ids'] = $cart->pluck('product_id');

            $data['total'] = $cart->sum('subtotal');

            $data['items_count'] = $cart->count();

            return $this->success($data, 'Item added to cart');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $user = auth()->user();

            $item = Cart::where(['user_id' => $user->id, 'id' => $id])->delete();

            return $this->successMessage('Item removed from cart.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}