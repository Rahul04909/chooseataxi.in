<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use App\Http\Resources\Api\V1\BrandResource;
use App\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $brands = Brand::query();

            if ($request->search) {
                $brands->where('name', 'like', '%'.trim($request->search).'%');
            }

            $brands = $brands->where(['status' => 'Active'])->orderBy('position', 'asc')->paginate($request->limit ? $request->limit : env('LIMIT'));

            $data['brands'] = BrandResource::collection($brands);
            $data['page'] = $request->page;

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $brand = Brand::where(['status' => 'Active','id' => $id])->first();

            if (!$brand) {
                return $this->error("Sorry! Brand not found.");
            }

            $data['brand'] =  new BrandResource($brand);

            $products = Product::query();

            if ($request->search) {
                $products->where('name', 'like', '%'.trim($request->search).'%');
            }

            $products = $products->whereHas('stock')->where(['status' => 'Active','parent_id' => 0,'brand_id' => $id])->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : env('LIMIT'));

            $data['products'] = ProductResource::collection($products);
            $data['page'] = $request->page;

            $message = "Brand Found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}