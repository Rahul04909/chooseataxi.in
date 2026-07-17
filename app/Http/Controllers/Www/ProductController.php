<?php
namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
        ]);

        try {
            $data['page'] = getPage('Products');

            $data['products'] = Product::getListingQuery($request);

            $count = $data['products']->count();

            $limit = $request->limit ? $request->limit : config('app.records_limit');

            $data['products'] = $data['products']->paginate($limit);

            $data['showing'] = 'Showing ' . ((($request->page ?? 1) - 1) * $limit) . ' - ' . $data['products']->count() . ' of ' . $count . ' results';

            if (request()->ajax() && $request->ax) {
                $data['view'] = view('www.products.pagination', $data)->render();
                return $this->success($data, "List found.");
            } else {

                $query = Product::getListingQuery($request, false);

                $data['min'] = getPrice($query->select(\DB::raw('MIN(products.price) AS min_price'))->first()->min_price ?? 0, false);

                $data['max'] = getPrice($query->select(\DB::raw('MAX(products.price) AS max_price'))->first()->max_price ?? 0, false);

                $data['collections'] = Collection::where(['parent_id' => null, 'status' => 'Active'])->get();

                return getView('www.products.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $slug)
    {
        $data['product'] = Product::getQuery($slug);

        if (! $data['product']) {
            abort('404');
        }
        $data['products'] = Product::where('id', '!=', $data['product']->id)
            ->where('status', 'Active')
            ->orderBy('position', 'asc')
            ->get();
        $data['user']        = auth()->user();
        $data['collections'] = Collection::where('status', 'Active')
            ->orderBy('position', 'asc')
            ->get();

        return getView('www.products.show', $data);
    }

    public function search(Request $request, $slug = null)
    {
        if ($slug) {

            $tourPackage = Package::where(['slug' => $slug, 'status' => 'Active', 'type' => 'Tour Package'])->first();
            if (! $tourPackage) {
                abort(404);
            }

            $user = auth()->user();
            $request->replace([
                'trip'         => 1,
                'phone_code'   => '91',
                'phone'        => '',
                'pickup'       => $tourPackage->pickup,
                'drop'         => json_encode([['drop' => $tourPackage->drop, 'dlat' => 0.000000, 'dlng' => 0.000000]]),
                'plat'         => 0.000000,
                'plng'         => 0.000000,
                'start_date'   => $request->start_date ?? date('Y-m-d'),
                'start_time'   => $request->start_time ?? date('H:i'),
                'end_date'     => $request->end_date ?? date('Y-m-d'),
                'end_time'     => $request->end_time ?? date('H:i'),
                'source_url'   => url()->current(),
                'distance'     => [$tourPackage->total_kms],
                'tour_package' => true,
                'gc'           => 0,
                'ax'           => $request->ax ? 1 : 0,
            ]);

            $data['user'] = $user;
        } else {

            if (! in_array($request->trip, [1, 2, 3, 4])) {
                abort(404);
            }
            $rules = [
                'phone_code' => 'required|numeric',
                'phone'      => 'required|numeric',
                'pickup'     => 'required|string',
                'start_date' => 'required|string',
                'start_time' => 'required|string',
                'end_date'   => 'required|string',
                'end_time'   => 'required|string',
            ];

            if (in_array($request->trip, [1, 2, 4])) {
                $rules['drop'] = 'required|string';
            }

            if ($request->trip == 3) {
                $rules['city_id']    = 'required|numeric|string';
                $rules['package_id'] = 'required|numeric|string';
            }
            $request->validate($rules);
        }

        try {
            $conditions                = [];
            $conditions['collections'] = [$request->trip];
            if ($request->trip == 3) {
                $conditions['packages'] = [$request->package_id];
            }

            if ($request->tour_package) {
                $conditions['packages'] = [$tourPackage->id];
                if (! request()->ajax() && ! $request->ax) {
                    $data['tourPackage'] = $tourPackage;
                    $data['packages']    = Package::where('id', '!=', $tourPackage->id)->where(['status' => 'Active', 'type' => 'Tour Package'])->orderBy('id', 'desc')->limit(5)->get();
                }
            }

            $conditions['order_by'] = 1;
            // return Product::getListingQuery($request, $conditions)->toRawSql();
            $products = Product::getListingQuery($request, $conditions)->get();
            if (! $products->count()) {
                $products = collect();
            }

            $cabsFareData     = getCabsFareData($request, $products, true);
            $data['inputs']   = $cabsFareData['inputs'];
            $data['products'] = $cabsFareData['cabs'];

            if ($request->gc == 1) {
                $user = getUser($request);

                if (! $user->hasRole('user')) {
                    $user->addRole(4);
                }

                $data['user'] = $user;

                Enquiry::create([
                    'request_no'  => getRequestId(),
                    'status'      => 'Scheduled',
                    'user_id'     => $user->id,
                    'type'        => 'Search Cab',
                    'phone'       => $request->phone,
                    'custom_data' => (object) $data,
                ]);
            }

            if (request()->ajax() && $request->ax) {
                $data['view']   = view('www.products.pagination', $data)->render();
                $data['inputs'] = $data['inputs'];
                return $this->success($data, "List found.");
            } else {
                $data['page'] = getPage('Search');
                return getView('www.products.index', $data);
            }

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}