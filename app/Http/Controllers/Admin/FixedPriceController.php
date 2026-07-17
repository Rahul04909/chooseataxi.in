<?php
namespace App\Http\Controllers\Admin;

use App\Exports\PackageExport;
use App\Http\Controllers\Controller;
use App\Imports\PackageImport;
use App\Models\Collection;
use App\Models\Package;
use App\Models\Product;
use App\Models\ProductPackage;
use Carbon\Carbon;
use Excel;
use Illuminate\Http\Request;

class FixedPriceController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Fixed price";
        $this->pn   = "Fixed prices";
        $this->rpn  = "fixed-prices";
        $this->itm  = "package";
        $this->itms = "packages";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $packages = Package::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $packages->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $packages->where('status', $request->status);
        }

        $packages->where('type', 'Fixed Price')->orderBy('id', 'desc');

        return $packages;
    }
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            $data['tnm']  = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm']  = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm']               = strtolower($this->sn);
        $data['rnm']               = $this->rpn;
        $conditions['collections'] = [1, 2, 4];
        $data['products']          = Product::getPackageQuery($conditions)->get();
        $data['collections']       = Collection::select('id', 'name')->whereIn('id', $conditions['collections'])->orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string',
            'pickup' => 'required|string',
            'drop'   => 'required|string',
        ]);

        try {
            $now = Carbon::now()->toDateTimeString();

            $inputs = [
                'name'             => ($request->pickup ? $request->pickup : '*') . ' To ' . ($request->drop ? $request->drop : ''),
                'pickup'           => $request->pickup,
                'drop'             => $request->drop,
                'slug'             => $request->slug,
                'match'            => $request->match,
                'tag_line'         => $request->tag_line,
                'description'      => $request->description,
                'type'             => 'Fixed Price',
                'toll'             => $request->toll,
                'tax'              => $request->tax,
                'night_charges'    => $request->night_charges,
                'driver_allowance' => $request->driver_allowance,
                'parking'          => $request->parking,
                'total_hours'      => $request->total_hours ?? 0,
                'total_kms'        => $request->total_kms ?? 0,
                'position'         => $request->position ?? 0,
                'status'           => $request->status,
            ];

            $package = Package::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );

            if ($request->id > 0) {
                ProductPackage::where('package_id', $package->id)->delete();
            }

            $cabInputs = [];

            if (! empty($request->product_id)) {
                for ($i = 0; $i < count($request->product_id); $i++) {
                    if ($request->price[$i]) {
                        $compare_at_price = getMrpValue($request->compare_at_price[$i], $request->price[$i]);
                        $price            = getPriceValue($request->compare_at_price[$i], $request->price[$i]);

                        $cabInputs[] = [
                            'package_id'           => $package->id,
                            'product_id'           => $request->product_id[$i],
                            'extra_per_km'         => $request->extra_per_km[$i],
                            'api_extra_per_km'     => $request->api_extra_per_km[$i],
                            'api_compare_at_price' => $request->api_compare_at_price[$i],
                            'api_price'            => $request->api_price[$i],
                            'compare_at_price'     => $compare_at_price,
                            'price'                => $price,
                            'created_at'           => $now,
                            'updated_at'           => $now,
                        ];
                    }
                }

                if (! empty($cabInputs)) {
                    ProductPackage::insert($cabInputs);
                    $cabInputs = [];
                }
            }

            $package->collectionIds()->sync($request->collection_ids);

            if ($request->pickup) {
                $pickup = array_filter(array_map('trim', explode(',', $request->pickup)));
            } else {
                $pickup = [];
            }

            if ($request->drop) {
                $drop = array_filter(array_map('trim', explode(',', $request->drop)));
            } else {
                $drop = [];
            }

            $inputs = [
                'tag_line'         => $request->tag_line,
                'description'      => $request->description,
                'type'             => 'Fixed Price',
                'toll'             => $request->toll,
                'tax'              => $request->tax,
                'night_charges'    => $request->night_charges,
                'driver_allowance' => $request->driver_allowance,
                'parking'          => $request->parking,
                'total_hours'      => $request->total_hours ?? 0,
                'total_kms'        => $request->total_kms ?? 0,
                'position'         => $request->position ?? 0,
                'status'           => $request->status,
            ];
            $array = [];
            if ((count($pickup) && count($drop)) && (count($pickup) > 1 || count($drop) > 1)) {
                for ($i = 0; $i < count($pickup); $i++) {
                    $array[] = 'first';
                    for ($j = 0; $j < count($drop); $j++) {
                        $array[] = 'second';

                        $package = Package::where('pickup', $pickup[$i])->where('drop', $drop[$j])->where('type', 'Fixed Price')->first();

                        $inputs['name']   = $pickup[$i] . ' To ' . $drop[$j];
                        $inputs['pickup'] = $pickup[$i];
                        $inputs['drop']   = $drop[$j];

                        if ($package) {
                            $package->update($inputs);
                            ProductPackage::where('package_id', $package->id)->delete();

                        } else {
                            $package = Package::create($inputs);
                        }

                        $cabInputs = [];

                        if (! empty($request->product_id)) {
                            for ($k = 0; $k < count($request->product_id); $k++) {
                                if ($request->price[$k]) {
                                    $compare_at_price = getMrpValue($request->compare_at_price[$k], $request->price[$k]);
                                    $price            = getPriceValue($request->compare_at_price[$k], $request->price[$k]);

                                    $cabInputs[] = [
                                        'package_id'       => $package->id,
                                        'product_id'       => $request->product_id[$k],
                                        'extra_per_km'     => $request->extra_per_km[$k],
                                        'compare_at_price' => $compare_at_price,
                                        'price'            => $price,
                                        'created_at'       => $now,
                                        'updated_at'       => $now,
                                    ];
                                }
                            }

                            if (! empty($cabInputs)) {
                                ProductPackage::insert($cabInputs);
                                $cabInputs = [];
                            }
                        }
                        $package->collectionIds()->sync($request->collection_ids);

                    }
                }
            } elseif (count($pickup) > 1 && ! count($drop)) {
                for ($i = 0; $i < count($pickup); $i++) {
                    $package = Package::where('pickup', $pickup[$i])->whereNull('drop')->where('type', 'Fixed Price')->first();

                    $inputs['name']   = $pickup[$i] . ' To *';
                    $inputs['pickup'] = $pickup[$i];
                    $inputs['drop']   = null;

                    if ($package) {
                        $package->update($inputs);
                        ProductPackage::where('package_id', $package->id)->delete();

                    } else {
                        Package::create($inputs);
                    }

                    $cabInputs = [];

                    if (! empty($request->product_id)) {
                        for ($k = 0; $k < count($request->product_id); $k++) {
                            if ($request->price[$k]) {
                                $compare_at_price = getMrpValue($request->compare_at_price[$k], $request->price[$k]);
                                $price            = getPriceValue($request->compare_at_price[$k], $request->price[$k]);

                                $cabInputs[] = [
                                    'package_id'       => $package->id,
                                    'product_id'       => $request->product_id[$k],
                                    'extra_per_km'     => $request->extra_per_km[$k],
                                    'compare_at_price' => $compare_at_price,
                                    'price'            => $price,
                                    'created_at'       => $now,
                                    'updated_at'       => $now,
                                ];
                            }
                        }

                        if (! empty($cabInputs)) {
                            ProductPackage::insert($cabInputs);
                            $cabInputs = [];
                        }
                    }
                    $package->collectionIds()->sync($request->collection_ids);

                }
            } elseif (! count($pickup) && count($drop) > 1) {
                for ($i = 0; $i < count($drop); $i++) {
                    $package = Package::whereNull('pickup')->where('drop', $drop[$i])->where('type', 'Fixed Price')->first();

                    $inputs['name']   = '* To ' . $drop[$i];
                    $inputs['pickup'] = null;
                    $inputs['drop']   = $drop[$i];

                    if ($package) {
                        $package->update($inputs);
                        ProductPackage::where('package_id', $package->id)->delete();

                    } else {
                        Package::create($inputs);
                    }

                    $cabInputs = [];

                    if (! empty($request->product_id)) {
                        for ($k = 0; $k < count($request->product_id); $k++) {
                            if ($request->price[$k]) {
                                $compare_at_price = getMrpValue($request->compare_at_price[$k], $request->price[$k]);
                                $price            = getPriceValue($request->compare_at_price[$k], $request->price[$k]);

                                $cabInputs[] = [
                                    'package_id'       => $package->id,
                                    'product_id'       => $request->product_id[$k],
                                    'extra_per_km'     => $request->extra_per_km[$k],
                                    'compare_at_price' => $compare_at_price,
                                    'price'            => $price,
                                    'created_at'       => $now,
                                    'updated_at'       => $now,
                                ];
                            }
                        }

                        if (! empty($cabInputs)) {
                            ProductPackage::insert($cabInputs);
                            $cabInputs = [];
                        }
                    }
                    $package->collectionIds()->sync($request->collection_ids);

                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {
        $package          = Package::where('id', $id)->where('type', 'Fixed Price')->first();
        $data[$this->itm] = $package;
        $data['tnm']      = strtolower($this->sn);
        $data['rnm']      = $this->rpn;

        $conditions['collections'] = [1, 2, 4];
        $conditions['packages']    = [$package->id];
        $data['products']          = Product::getPackageQuery($conditions)->get();
        $data['collections']       = Collection::select('id', 'name')->whereIn('id', $conditions['collections'])->orderBy('name', 'asc')->get();

        $data['collectionIds'] = $package->collectionIds()->pluck('collection_id')->toArray();

        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $packages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($packages->count()) {
                $data[$this->itms] = $packages;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function storeSorting(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
        ]);

        try {
            Package::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $packages = Package::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($packages->count()) {
                foreach ($packages as $key => $package) {
                    $package->update([
                        'id'       => $package->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $packages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($packages->count()) {
                return Excel::download(new PackageExport($packages), 'Packages-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx',
        ]);
        try {
            Excel::import(new PackageImport(), request()->file('file'));
            return $this->successMessage($this->pn . ' file imported successfully.');
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'    => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $package = Package::find($request->id);
            if ($package) {
                if ($package->getMedia($request->media)->count()) {
                    $package->clearMediaCollection($request->media);
                }
                return $this->successMessage('Sorry! Image deleted successfully.');
            } else {
                return $this->error('Sorry! Something went wrong.');
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $packages = Package::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($packages->get() as $package) {
                        if ($package->getMedia('image')->count()) {
                            $package->clearMediaCollection('image');
                        }
                    }
                    $packages->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $packages->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $packages->update(['status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
