<?php

namespace App\Http\Controllers\Api\Partner\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\OfferCab;
use App\Http\Resources\Api\Partner\V2\OfferCabResource;

class OfferCabController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Offer cab";
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'limit' => 'numeric',
        ]);

        try {
            $cars = OfferCab::where(['user_id' => auth()->id(), 'booking' => 'Yes'])->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['cars'] = OfferCabResource::collection($cars);
            $data['page'] = $request->page;

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $data['products'] = OfferCab::select('id', 'name')->whereHas('collections', function ($query) {
                $query->where(['status' => 'Active', 'option_id' => 5]);
            })
             ->orderBy('position', 'asc')->where(['status' => 'active','booking' => 'No'])->orderBy('name', 'asc')->get();

            $message = $this->msg . " create";

            return $this->success($data, $message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate(OfferCab::rulesCar());

        try {
            if (OfferCab::where(['user_id' => auth()->id(), 'booking' => 'Yes'])->count() >= 3) {
                return $this->error('Sorry! You can add up to 3 cars.');
            }

            $product = OfferCab::where(['name' => $request->name, 'status' => 'Active', 'user_id' => 1])->first();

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

            $product = OfferCab::updateOrCreate(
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
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $car = OfferCab::where(['id' => $id, 'user_id' => auth()->id()])->first();

            if (!$car) {
                return $this->error($this->msg . " details not found.");
            }

            $data['products'] = OfferCab::select('id', 'name')->whereHas('collections', function ($query) {
                $query->where(['status' => 'Active', 'option_id' => 5]);
            })
            ->orderBy('position', 'asc')->where(['status' => 'active','booking' => 'No'])->orderBy('name', 'asc')->get();

            $data['car'] = new OfferCabResource($car);

            $message = $this->msg . " details.";
            return $this->success($data, $message);

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            OfferCab::where(['user_id' => auth()->id(),'id' => $id, 'booking' => 'Yes'])->delete();
            $message = $this->msg . " deleted successfully.";
            return $this->successMessage($message);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
