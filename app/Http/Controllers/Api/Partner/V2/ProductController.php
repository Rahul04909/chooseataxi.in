<?php
namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Partner\V2\ProductResource;
use App\Models\Product;
use App\Models\Type;
use Illuminate\Http\Request;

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
            $cars = Product::where(['user_id' => auth()->id(), 'booking' => 'Yes']);
            if ($request->search) {
                $cars->where(function ($query) use ($request) {
                    $query->where('vehicle_no', 'like', '%' . $request->search . '%')->orWhere('type', 'like', '%' . $request->search . '%');
                });
            }
            $cars = $cars->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['vehicles'] = ProductResource::collection($cars);
            $data['hasData'] = $cars->hasMorePages();

            if ($request->page == 1) {
                $data['cars'] = Product::select('id', 'name')->whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                    ->orderBy('position', 'asc')->where(['status' => 'Active', 'booking' => 'No'])->orderBy('position', 'asc')->get();

                $data['types'] = Type::select('id', 'name')->where(['status' => 'Active'])->orderBy('position', 'asc')->get();
                $data['seats'] = [
                    ['id' => 5, 'name' => '4+1 Seater'],
                    ['id' => 7, 'name' => '6+1 Seater'],
                    ['id' => 13, 'name' => '12+1 Seater'],
                ];
            } else {
                $data['seats'] = $data['types'] = $data['cars'] = [];
            }

            return $this->success($data, "List found.");
        } catch (Exception $e) {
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
                'total_seats' => $request->total_seats,
                'type' => $request->type,
                'insurance_expiry_date' => $request->insurance_expiry_date,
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

            if ($request->hasFile('insurance_image') && $request->file('insurance_image')->isValid()) {
                if ($product->getMedia('insurance_image')->count()) {
                    $product->clearMediaCollection('insurance_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $product->addMediaFromRequest('insurance_image')->usingFileName(time() . '.' . $request->insurance_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('insurance_image', 's3');
                } else {
                    $product->addMediaFromRequest('insurance_image')->usingFileName(time() . '.' . $request->insurance_image->extension())->toMediaCollection('insurance_image');
                }
            }

            if ($request->hasFile('permit_image') && $request->file('permit_image')->isValid()) {
                if ($product->getMedia('permit_image')->count()) {
                    $product->clearMediaCollection('permit_image');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $product->addMediaFromRequest('permit_image')->usingFileName(time() . '.' . $request->permit_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('permit_image', 's3');
                } else {
                    $product->addMediaFromRequest('permit_image')->usingFileName(time() . '.' . $request->permit_image->extension())->toMediaCollection('permit_image');
                }
            }

            $message = $this->msg . " saved successfully.";
            $data['vehicle'] = new ProductResource($product->refresh());
            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            if ($id) {
                $car = Product::where(['id' => $id, 'user_id' => auth()->id()])->first();

                if (!$car) {
                    return $this->error($this->msg . " details not found.");
                }

                $data['vehicle'] = new ProductResource($car);
            } else {
                $data['vehicle'] = null;
            }
            if ($request->store) {
                $data['cars'] = Product::select('id', 'name')->whereHas('collections', function ($query) {
                    $query->where(['status' => 'Active', 'option_id' => 5]);
                })
                    ->orderBy('position', 'asc')->where(['status' => 'Active', 'booking' => 'No'])->orderBy('position', 'asc')->get();

                $data['types'] = Type::select('id', 'name')->where(['status' => 'Active'])->orderBy('position', 'asc')->get();
                $data['seats'] = [
                    ['id' => 5, 'name' => '4+1 Seater'],
                    ['id' => 7, 'name' => '6+1 Seater'],
                    ['id' => 13, 'name' => '12+1 Seater'],
                ];
            }

            $message = $this->msg . " details.";
            return $this->success($data, $message);

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Product::where(['user_id' => auth()->id(), 'id' => $id, 'booking' => 'Yes'])->delete();
            $message = $this->msg . " deleted successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
