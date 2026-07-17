<?php

namespace App\Http\Controllers\Api\Partner\V1;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Type;
use App\Models\Brand;
use App\Http\Resources\Api\Partner\V1\ProductResource;

class ProductController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Car";
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $cars = Product::where(['user_id' => auth()->id(), 'booking' => 'Yes'])->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['cars'] = ProductResource::collection($cars);
            $data['hasData'] = Product::where(['user_id' => auth()->id(), 'booking' => 'Yes'])->count() > config('app.records_limit') * $request->page?true:false;

            return $this->success($data, "List found.");
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $data['cars'] = Product::select('id', 'name')->whereHas('collections', function ($query) {
                $query->where(['status' => 'Active', 'option_id' => 5]);
            })
             ->orderBy('position', 'asc')->where(['status' => 'active','booking' => 'No'])->orderBy('name', 'asc')->get();

            $message = $this->msg . " create";

            return $this->success($data, $message);
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate(Product::rulesCar());

        try {

            $product = Product::where(['id' => $request->product_id, 'status' => 'Active', 'booking' => 'No'])->first();

            if (!$product) {
                return $this->error('Sorry! Car not found');
            }

            $typeIds = $product->types()->pluck('option_id')->toArray();

            $inputs = [
                'name' => $product->name,
                'menu_name' => $product->name,
                'vehicle_no' => strtoupper($request->vehicle_no),
                'total_seats' => $product->total_seats,
                'brand_id' => $product->brand_id,
                'booking' => "Yes",
                'user_id' => auth()->id(),
            ];

            $product = Product::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );

            $product->types()->syncWithPivotValues($typeIds, ['type' => 'Type']);

            if ($request->hasFile('front_image') && $request->file('front_image')->isValid()) {
                if ($product->getMedia('front_image')->count()) {
                    $product->clearMediaCollection('front_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $product->addMediaFromRequest('front_image')->usingFileName(time() . '.' . $request->front_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('front_image', 's3');
                } else {
                    $product->addMediaFromRequest('front_image')->usingFileName(time() . '.' . $request->front_image->extension())->toMediaCollection('front_image');
                }
            }

            if ($request->hasFile('back_image') && $request->file('back_image')->isValid()) {
                if ($product->getMedia('back_image')->count()) {
                    $product->clearMediaCollection('back_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $product->addMediaFromRequest('back_image')->usingFileName(time() . '.' . $request->back_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('back_image', 's3');
                } else {
                    $product->addMediaFromRequest('back_image')->usingFileName(time() . '.' . $request->back_image->extension())->toMediaCollection('back_image');
                }
            }


            $message = $this->msg . " saved successfully.";

            return $this->successMessage($message);
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            if($id){
                $car = Product::where(['id' => $id, 'user_id' => auth()->id()])->first();

                if(!$car) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['car'] = new ProductResource($car);

                $data['carMapped'] = new ProductResource(Product::whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                ->where(['status' => 'active','booking' => 'No','name' => $car->name])->first());
            }else{
                $data['car'] = null;
            }

            $cars = Product::whereHas('collections', function ($query) {
                $query->where(['status' => 'Active', 'option_id' => 5]);
            })
            ->orderBy('position', 'asc')->where(['status' => 'active','booking' => 'No'])->orderBy('position', 'asc')->get();

            $data['cars'] = ProductResource::collection($cars);

            $message = $this->msg . " details.";
            return $this->success($data, $message);

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Product::where(['user_id' => auth()->id(),'id' => $id, 'booking' => 'Yes'])->delete();
            $message = $this->msg . " deleted successfully.";
            return $this->successMessage($message);
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}