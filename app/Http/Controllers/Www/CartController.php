<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use DB;
use App\Models\Country;
use App\Models\State;

class CartController extends Controller
{
    private $resValues;

    public function __construct()
    {
        $this->resValues = ['www.cart.index','www.cart.checkout'];
    }

    public function index(Request $request)
    {
        try {
            $data['cart'] = cart();
            $data['count'] = $data['cart']->count;
            $data['action'] = true;
            if (request()->ajax() && $request->ax) {
                $data['view'] = view('www.cart.pagination', $data)->render();
                return $this->success($data, "List found.");
            } else {
                $data['page'] = getPage('Cart');
                return view('www.cart.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function checkout(Request $request)
    {
        try {
            $data['cart'] = cart();

            if (!$data['cart']->count) {
                return redirect(route('www.cart.index'));
            }
            $data['user'] = auth()->user();

            $data['countries'] = Country::select('id', 'name')->where('status', 'Active')->orderBy('name', 'asc')->get();
            $data['states'] = State::select('id', 'name')->where('status', 'Active')->where('country_id', 101)->orderBy('name', 'asc')->get();

            if (request()->ajax() && $request->ax) {
                return $this->successMessage(view('www.checkout.pagination', $data)->render());
            } else {
                $data['page'] = getPage('Checkout');
                return view('www.checkout.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'id' => 'required|numeric',
            'res' => 'required|string',
            'type' => 'required|in:add,remove',
            'quantity' => 'required|numeric',
        ];
        if($request->type == "remove") {
            unset($rules['quantity']);
        }
        $request->validate($rules);

        try {
            if($request->type == "remove") {
                $product = Cart::where([
                    'id' => $request->id,
                    auth()->check() ? 'user_id' : 'uuid' => auth()->check() ? auth()->id() : getUUID(),
                ])->delete();
                $message = "Removed from cart";
            } else {
                $product = Cart::where([
                    'product_id' => $request->id,
                    auth()->check() ? 'user_id' : 'uuid' => auth()->check() ? auth()->id() : getUUID(),
                ])->first();

                if($product) {
                    $product->quantity = $request->quantity;
                    $product->save();
                } else {
                    $product = Cart::create([
                        'product_id' => $request->id,
                        'quantity' => $request->quantity,
                        'user_id' => auth()->check() ? auth()->id() : null,
                        'uuid' => getUUID(),
                    ]);
                }
                $message = "Added to cart";
            }


            $data['cart'] = cart();
            $data['count'] = $data['cart']->count;
            $data['action'] = true;
            if(in_array($request->res, $this->resValues)) {
                $data['cart'] = view('www.cart.pagination', $data)->render();
            } else {
                $data['count_header'] = $data['cart']->countHeader;
                $data['cart'] = view('www.cart.sidebar', $data)->render();
            }
            return $this->success($data, $message);

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function addCoupon(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        try {

            $product = Cart::where([
                'product_id' => $request->id,
                auth()->check() ? 'user_id' : 'uuid' => auth()->check() ? auth()->id() : getUUID(),
            ])->first();

            if($product) {
                $product->quantity = $request->quantity;
                $product->save();
            } else {
                $product = Cart::create([
                    'product_id' => $request->id,
                    'quantity' => $request->quantity,
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'uuid' => getUUID(),
                ]);
            }

            $data['cart'] = view('www.cart.pagination', ['action' => true])->render();

            return $this->success($data, 'Added to cart');

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function removeCoupon(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        try {

            $product = Cart::where([
                'product_id' => $request->id,
                auth()->check() ? 'user_id' : 'uuid' => auth()->check() ? auth()->id() : getUUID(),
            ])->first();

            if($product) {
                $product->quantity = $request->quantity;
                $product->save();
            } else {
                $product = Cart::create([
                    'product_id' => $request->id,
                    'quantity' => $request->quantity,
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'uuid' => getUUID(),
                ]);
            }

            $data['cart'] = view('www.cart.pagination', ['action' => true])->render();

            return $this->success($data, 'Added to cart');

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
