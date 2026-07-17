<?php

namespace App\Http\Controllers\Api\V1;

use AppHttpControllersController;
use Illuminate\Http\Request;
use App\Http\Resources\Api\V2\Common\SliderResource;
use App\Models\Slider;

class OfferController extends Controller
{
    public $msg;

    public function __construct()
    {
        $this->msg = "Offer";
    }
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'required|numeric',
            'category_id' => 'required|in:1,2,3',
            'limit' => 'numeric',
        ]);

        try {
            $offers = Slider::query();

            if ($request->search) {
                $offers->where('name', 'like', '%'.trim($request->search).'%');
            }

            $offers = $offers->where(['status' => 'Active', 'type' => 'Offer'])->orderBy('id', 'desc')->paginate(20);

            $data['offers'] = SliderResource::collection($offers);
            $data['page'] = $request->page;

            $message = $this->msg."s listing.";

            return $this->success($data, $message);
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
