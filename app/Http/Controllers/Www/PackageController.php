<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Package');

        $packages = Package::query()->where('type', 'Tour Package');

        if ($request->search) {
            $packages->where(DB::raw("CONCAT(name)"), 'like', '%' . trim($request->search) . '%');
        }

        $data['packages'] = $packages->where('status', 'Active')->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.packages.pagination', $data)->render();
        } else {
            return getView('www.packages.index', $data);
        }
    }



    public function show(Request $request, $slug)
    {

        $package = Package::where(['slug' => $slug, 'status' => 'Active','type' => 'Tour Package'])->first();
        if (empty($package)) {
            abort(404);
        }
        $data['package'] = $package;

        $user = auth()->user();
        $request->replace([
            'trip' => 1,
            'phone_code' => '91',
            'phone' => '',
            'pickup' => $package->pickup,
            'drop' => json_encode([['drop' => $package->drop, 'dlat' => 0.000000, 'dlng' => 0.000000 ]]),
            'plat' => 0.000000,
            'plng' => 0.000000,
            'start_date' => date('Y-m-d'),
            'start_time' => date('H:i'),
            'end_date' => date('Y-m-d'),
            'end_time' => date('H:i'),
            'source_url' => url()->current(),
            'distance' => [$package->total_kms],
            'tour_package' => true,
        ]);

        $conditions = [];
        $conditions['collections'] = [$request->trip];
        $conditions['packages'] = [$package->id];
        $conditions['order_by'] = 1;
        $products = Product::getListingQuery($request, $conditions)->get();
        if($products->count()) {
            $cabsFareData = getCabsFareData($request, $products);
            $data['inputs'] = $cabsFareData['inputs'];
            $data['products'] = $cabsFareData['cabs'];
        }
        $data['packages'] =  Package::where('id', '!=', $package->id)->where(['status' => 'Active','type' => 'Tour Package'])->orderBy('id', 'desc')->limit(5)->get();

        $data['user'] = $user;

        return getView('www.packages.show', $data);
    }
}
