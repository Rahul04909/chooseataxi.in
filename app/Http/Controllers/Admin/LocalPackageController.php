<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Product;
use App\Models\ServiceCity;
use App\Models\Collection;
use App\Models\PackageFrequentlyAskedQuestion;
use App\Models\ProductPackage;
use App\Exports\PackageExport;
use App\Imports\PackageImport;
use Excel;
use Carbon\Carbon;

class LocalPackageController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Local package";
        $this->pn = "Local packages";
        $this->rpn = "local-packages";
        $this->itm = "package";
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

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $packages->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $packages->where('status', $request->status);
        }

        $packages->where('type', 'Local Package')->orderBy('id', 'desc');

        return $packages;
    }
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            $data['tnm'] = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm'] = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $conditions['collections'] = [3];
        $data['products'] = Product::getPackageQuery($conditions)->get();
        $data['collections'] = Collection::select('id', 'name')->whereIn('id', $conditions['collections'])->orderBy('name', 'asc')->get();
        $data['serviceCities'] = ServiceCity::orderBy('name', 'asc')->get();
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
            'name' => 'required|string',
        ]);
        try {

            $package = Package::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'slug' => $request->slug,
                    'pickup' => $request->pickup,
                    'drop' => $request->drop,
                    'type' => 'Local Package',
                    'toll' => $request->toll,
                    'tax' => $request->tax,
                    'night_charges' => $request->night_charges,
                    'driver_allowance' => $request->driver_allowance,
                    'parking' => $request->parking,
                    'tag_line' => $request->tag_line,
                    'description' => $request->description,
                    'total_hours' => $request->total_hours ?? 0,
                    'total_kms' => $request->total_kms,
                    'position' => $request->position ?? 0,
                    'status' => $request->status,
                ]
            );

            if ($request->id > 0) {
                ProductPackage::where('package_id', $package->id)->delete();
                PackageFrequentlyAskedQuestion::where('package_id', $package->id)->delete();
            }

            $inputs = [];
            $now = Carbon::now()->toDateTimeString();

            if (!empty($request->product_id)) {
                for ($i = 0; $i < count($request->product_id); $i++) {
                    if($request->price[$i]) {
                        $compare_at_price = getMrpValue($request->compare_at_price[$i], $request->price[$i]);
                        $price = getPriceValue($request->compare_at_price[$i], $request->price[$i]);

                        $inputs[] = [
                            'package_id' => $package->id,
                            'product_id' => $request->product_id[$i],
                            'extra_per_km' => $request->extra_per_km[$i],
                            'compare_at_price' => $compare_at_price,
                            'price' => $price,
                            'created_at' => $now,
                            'updated_at' => $now
                        ];
                    }
                }

                if (!empty($inputs)) {
                    ProductPackage::insert($inputs);
                    $inputs = [];
                }
            }

            if (!empty($request->questions)) {
                for ($i = 0; $i < count($request->questions); $i++) {
                    if($request->questions[$i] && $request->answers[$i]) {
                        $inputs[] = [
                            'package_id' => $package->id,
                            'question' => $request->questions[$i],
                            'answer' => $request->answers[$i],
                            'created_at' => $now,
                            'updated_at' => $now
                        ];
                    }
                }
                if(count($inputs)) {
                    PackageFrequentlyAskedQuestion::insert($inputs);
                    $inputs = [];
                }
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($package->getMedia('image')->count()) {
                    $package->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $package->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $package->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }


            $package->collectionIds()->sync($request->collection_ids);
            $package->serviceCities()->sync($request->service_city_ids);

            $package->sourceIds()->syncWithPivotValues($request->source_ids, ['type' => 'Source']);

            $package->destinationIds()->syncWithPivotValues($request->destination_ids, ['type' => 'Destination']);

            $package->sourceTopCitiesIds()->syncWithPivotValues($request->stc_ids, ['type' => 'Source Top City']);

            $package->destinationTopCitiesIds()->syncWithPivotValues($request->dtc_ids, ['type' => 'Destination Top City']);

            $package->sourceNearbyCitiesIds()->syncWithPivotValues($request->snc_ids, ['type' => 'Source Nearby City']);

            $package->destinationNearbyCitiesIds()->syncWithPivotValues($request->dnc_ids, ['type' => 'Destination Nearby City']);

            $package->sourceAirportIds()->syncWithPivotValues($request->sa_ids, ['type' => 'Source Airport']);

            $package->destinationAirportIds()->syncWithPivotValues($request->da_ids, ['type' => 'Destination Airport']);

            $package->topIds()->where('type', 'Top City')->syncWithPivotValues($request->top_ids, ['type' => 'Top City']);

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {

        $package = Package::where('id', $id)->where('type', 'Local Package')->first();

        $data[$this->itm] = $package;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;

        $conditions['collections'] = [3];
        $conditions['packages'] = [$package->id];
        $data['products'] = Product::getPackageQuery($conditions)->get();

        $data['collections'] = Collection::select('id', 'name')->whereIn('id', $conditions['collections'])->orderBy('name', 'asc')->get();
        $data['serviceCities'] = ServiceCity::orderBy('name', 'asc')->get();

        $data['collectionIds'] = $package->collectionIds()->pluck('collection_id')->toArray();
        $data['sourceIds'] = $package->sourceIds()->pluck('link_id')->toArray();
        $data['serviceCityIds'] = $package->serviceCities()->pluck('service_city_id')->toArray();

        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $packages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($packages->count()) {
                $data[$this->itms] = $packages;
                $data['tnm'] = $this->pn;
                $data['rnm'] = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch(Exception $e) {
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
                        'id' => $package->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $packages = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($packages->count()) {
                return Excel::download(new PackageExport($packages), 'Packages-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch(Exception $e) {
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
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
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
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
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
                    $packages->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $packages->update([ 'status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
