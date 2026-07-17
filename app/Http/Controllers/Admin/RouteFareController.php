<?php
namespace App\Http\Controllers\Admin;

use App\Exports\RouteFareExport;
use App\Http\Controllers\Controller;
use App\Imports\RouteFareImport;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductRouteFare;
use App\Models\RouteFare;
use Carbon\Carbon;
use Excel;
use Illuminate\Http\Request;

class RouteFareController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Route fare";
        $this->pn   = "Route fares";
        $this->rpn  = "route-fares";
        $this->itm  = "routeFare";
        $this->itms = "routeFares";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $routeFares = RouteFare::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $routeFares->where(function ($query) use ($request) {
                $query->where('pickup', 'like', '%' . $request->search . '%')
                    ->orWhere('drop', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $routeFares->where('status', $request->status);
        }

        $routeFares->orderBy('id', 'desc');

        return $routeFares;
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
        $data['products']          = Product::getRouteFareQuery($conditions)->get();
        $data['collections']       = Collection::select('id', 'name')->orderBy('name', 'asc')->get();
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
        $rules['fare'] = 'required|numeric';

        if (! $request->pickup && ! $request->drop) {
            $rules['pickup'] = 'required|string';
        }

        $request->validate($rules);
        try {

            $inputs = [
                'fare'             => $request->fare,
                'toll'             => $request->toll,
                'tax'              => $request->tax,
                'match'            => $request->match,
                'night_charges'    => $request->night_charges,
                'driver_allowance' => $request->driver_allowance,
                'parking'          => $request->parking,
                'status'           => $request->status,
            ];

            $inputs['name']   = ($request->pickup ? $request->pickup : '*') . ' To ' . ($request->drop ? $request->drop : '');
            $inputs['pickup'] = $request->pickup;
            $inputs['drop']   = $request->drop;

            $routeFare = RouteFare::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($routeFare->getMedia('image')->count()) {
                    $routeFare->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $routeFare->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $routeFare->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            if ($request->id > 0) {
                ProductRouteFare::where('route_fare_id', $routeFare->id)->delete();
            }

            $cabInputs = [];

            $now = Carbon::now()->toDateTimeString();

            if (! empty($request->product_id)) {
                for ($k = 0; $k < count($request->product_id); $k++) {
                    if ($request->price[$k]) {
                        $compare_at_price = getMrpValue($request->compare_at_price[$k], $request->price[$k]);
                        $price            = getPriceValue($request->compare_at_price[$k], $request->price[$k]);

                        $cabInputs[] = [
                            'route_fare_id'        => $routeFare->id,
                            'product_id'           => $request->product_id[$k],
                            'extra_per_km'         => $request->extra_per_km[$k],
                            'api_extra_per_km'     => $request->api_extra_per_km[$k],
                            'api_compare_at_price' => $request->api_compare_at_price[$k],
                            'api_price'            => $request->api_price[$k],
                            'compare_at_price'     => $compare_at_price,
                            'price'                => $price,
                            'created_at'           => $now,
                            'updated_at'           => $now,
                        ];
                    }
                }

                if (! empty($cabInputs)) {
                    ProductRouteFare::insert($cabInputs);
                    $cabInputs = [];
                }
            }

            $routeFare->collections()->sync($request->collection_ids);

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

            if ((count($pickup) && count($drop)) && (count($pickup) > 1 || count($drop) > 1)) {
                for ($i = 0; $i < count($pickup); $i++) {
                    for ($j = 0; $j < count($drop); $j++) {
                        $routeFare = RouteFare::where('pickup', $pickup[$i])->where('drop', $drop[$j])->first();

                        $inputs['name']   = $pickup[$i] . ' To ' . $drop[$j];
                        $inputs['pickup'] = $pickup[$i];
                        $inputs['drop']   = $drop[$j];
                        if ($routeFare) {
                            $routeFare->update($inputs);
                        } else {
                            RouteFare::create($inputs);
                        }
                        $routeFare->collections()->sync($request->collection_ids);

                    }
                }
            } elseif (count($pickup) > 1 && ! count($drop)) {
                for ($i = 0; $i < count($pickup); $i++) {
                    $routeFare = RouteFare::where('pickup', $pickup[$i])->whereNull('drop')->first();

                    $inputs['name']   = $pickup[$i] . ' To *';
                    $inputs['pickup'] = $pickup[$i];
                    $inputs['drop']   = null;

                    if ($routeFare) {
                        $routeFare->update($inputs);
                    } else {
                        RouteFare::create($inputs);
                    }
                    $routeFare->collections()->sync($request->collection_ids);

                }
            } elseif (! count($pickup) && count($drop) > 1) {
                for ($i = 0; $i < count($drop); $i++) {
                    $routeFare = RouteFare::whereNull('pickup')->where('drop', $drop[$i])->first();

                    $inputs['name']   = '* To ' . $drop[$i];
                    $inputs['pickup'] = null;
                    $inputs['drop']   = $drop[$i];

                    if ($routeFare) {
                        $routeFare->update($inputs);
                    } else {
                        RouteFare::create($inputs);
                    }
                    $routeFare->collections()->sync($request->collection_ids);

                }
            }
            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(RouteFare $routeFare)
    {
        $data[$this->itm]      = $routeFare;
        $data['tnm']           = strtolower($this->sn);
        $data['rnm']           = $this->rpn;
        $data['collections']   = Collection::select('id', 'name')->orderBy('name', 'asc')->get();
        $data['collectionIds'] = $routeFare->collections()->pluck('collection_id')->toArray();

        $conditions['collections'] = [1, 2, 4];
        $conditions['routeFares']  = [$routeFare->id];
        $data['products']          = Product::getRouteFareQuery($conditions)->get();

        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $routeFares = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($routeFares->count()) {
                $data[$this->itms] = $routeFares;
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
            RouteFare::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $routeFares = RouteFare::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($routeFares->count()) {
                foreach ($routeFares as $key => $routeFare) {
                    $routeFare->update([
                        'id'       => $routeFare->id,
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
            $routeFares = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($routeFares->count()) {
                return Excel::download(new RouteFareExport($routeFares), 'RouteFares-' . time() . '.xlsx');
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
            Excel::import(new RouteFareImport(), request()->file('file'));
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
            $routeFare = RouteFare::find($request->id);
            if ($routeFare) {
                if ($routeFare->getMedia($request->media)->count()) {
                    $routeFare->clearMediaCollection($request->media);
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
            $routeFares = RouteFare::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($routeFares->get() as $routeFare) {
                        if ($routeFare->getMedia('image')->count()) {
                            $routeFare->clearMediaCollection('image');
                        }
                    }
                    $routeFares->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $routeFares->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $routeFares->update(['status' => 'Inactive']);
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