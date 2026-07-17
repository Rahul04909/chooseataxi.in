<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $categories = Category::query();

            if ($request->search) {
                $categories->where('name', 'like', '%'.trim($request->search).'%');
            }

            $categories = $categories->where(['status' => 'Active'])->orderBy('position', 'asc')->paginate($request->limit ? $request->limit : env('LIMIT'));

            $data['categories'] = CategoryResource::collection($categories);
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
            $category = Category::where(['status' => 'Active','id' => $id])->first();

            if (!$category) {
                return $this->error("Sorry! Category not found.");
            }

            $data['category'] =  new CategoryResource($category);

            $products = Product::query();

            if ($request->search) {
                $products->where('name', 'like', '%'.trim($request->search).'%');
            }

            $products = $products->whereHas('categories', function ($query) use ($id) {
                $query->where('cat_id', $id);
            })->whereHas('stock')->where(['status' => 'Active','parent_id' => 0])->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : env('LIMIT'));

            $data['products'] = ProductResource::collection($products);
            $data['page'] = $request->page;

            $message = "Category Found.";
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}