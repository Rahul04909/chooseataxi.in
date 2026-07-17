<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Page;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Hospitals');

        $brands = Brand::query();

        if ($request->search) {
            $brands->where(DB::raw("CONCAT(name)"), 'like', '%' . trim($request->search) . '%');
        }

        $data['brands'] = $brands->where('status', 'Active')->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.brands.pagination', $data)->render();
        } else {
            return getView('www.brands.index', $data);
        }
    }



    public function show($slug)
    {
        $brand = Brand::where(['slug' => $slug, 'status' => 'Active'])->first();
        if (empty($brand)) {
            abort(404);
        }
        $data['brand'] = $brand;
        $data['brands'] =  Brand::where('id', '!=', $brand->id)->orderBy('id', 'desc')->limit(5)->get();

        $data['user'] = auth()->user();
        return getView('www.brands.show', $data);
    }
}
