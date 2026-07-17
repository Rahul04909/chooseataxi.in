<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use App\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'brand_id' => 'nullable|numeric',
            'category_id' => 'nullable|numeric',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $products = Product::query();

            if ($request->search) {
                $products->where('title', 'like', '%'.trim($request->search).'%');
            }

            if ($request->brand_id) {
                $products->where('brand_id', $request->brand_id);
            }

            if ($request->category_id) {
                $products->whereHas('categories', function ($query) use ($request) {
                    $query->where('cat_id', $request->category_id);
                });
            }

            $products = $products->whereHas('stock')->where(['status' => 'Active', 'parent_id' => 0])->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : env('LIMIT'));
            $data['products'] = ProductResource::collection($products);
            $data['page'] = $request->page;

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $product = Product::whereHas('stock')->where(['status' => 'Active', 'parent_id' => 0,'id' => $id])->first();

            if (!$product) {
                return $this->error("Sorry! Product not found.");
            }

            $data['product'] =  new ProductResource($category);

            $message = "Product Found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}