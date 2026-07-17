<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductWishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
        ]);

        try {
            $data['page'] = getPage('Wishlist');

            $data['products'] = Product::getListingQuery($request, true, true);

            $count = $data['products']->count();

            $limit = $request->limit ? $request->limit : config('app.records_limit');

            $data['products'] = $data['products']->paginate($limit);

            $data['showing'] = 'Showing ' . ((($request->page ?? 1) - 1) * $limit) . ' - ' . $data['products']->count() . ' of ' . $count . ' results';
            $data['user'] = auth()->user();

            if (request()->ajax() && $request->ax) {
                $data['view'] = view('www.wishlist.pagination', $data)->render();
                return $this->success($data, "List found.");
            } else {
                return view('www.wishlist.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
        ]);

        try {
            $product = ProductWishlist::where([
                'product_id' => $request->id,
                auth()->check() ? 'user_id' : 'uuid' => auth()->check() ? auth()->id() : getUUID(),
            ])->first();

            if(!$product) {
                $inputs = [
                    'product_id' => $request->id,
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'uuid' => getUUID(),
                ];
                ProductWishlist::create($inputs);
                $message = 'Added to wishlist';
            } else {
                $product->delete();
                $message = 'Add to wishlist';
            }

            return $this->successMessage($message);

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'user_id' => 'nullable|numeric',
            'uuid' => 'required|string',
        ]);

        try {

            ProductWishlist::where([
                'product_id' => $request->id,
                'user_id' => $request->user_id,
                'uuid' => $request->uuid,
            ])->delete();

            return $this->successMessage('Removed from wishlist');

        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
