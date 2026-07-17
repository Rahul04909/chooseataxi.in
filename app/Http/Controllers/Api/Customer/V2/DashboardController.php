<?php

namespace App\Http\Controllers\Api\V2;

use AppHttpControllersController;
use App\Http\Resources\Api\V1\SliderResource;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\OfferResource;
use App\Http\Resources\Api\V1\BrandResource;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Slider;
use App\Models\Brand;
use App\Models\Offer;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();

            $data['categories']  = CategoryResource::collection(Category::where(['status' => 'Active', 'parent_id' => 0])->orderBy('position', 'asc')->limit(12)->get());

            $data['sliders'] = SliderResource::collection(Slider::where(['status' => 'Active'])->orderBy('position', 'asc')->limit(5)->get());

            $data['sub_categories']  = CategoryResource::collection(Category::where(['status' => 'Active'])->where('parent_id', '!=', 0)->orderBy('position', 'asc')->limit(20)->get());

            $data['brands']  = BrandResource::collection(Brand::where(['status' => 'Active'])->orderBy('position', 'asc')->limit(20)->get());

            $data['offers']  = OfferResource::collection(Offer::where(['status' => 'Active'])->orderBy('position', 'asc')->limit(20)->get());

            return $this->success($data, "List found.");
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}