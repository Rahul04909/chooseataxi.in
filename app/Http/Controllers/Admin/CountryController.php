<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Collection;
use App\Exports\CountryExport;
use App\Imports\CountryImport;
use Excel;

class CountryController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Country";
        $this->pn = "Countries";
        $this->rpn = "countries";
        $this->itm = "country";
        $this->itms = "countries";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $countries = Country::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $countries->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $countries->where('status', $request->status);
        }

        $countries->orderBy('name', 'asc');

        return $countries;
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

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.'.$this->rpn.'.pagination', $data)->render();
            } else {
                return view('admin.'.$this->rpn.'.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        return view('admin.'.$this->rpn.'.create', $data);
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
            'name' => 'required|string|unique:countries,name,'.$request->id,
        ]);
        try {
            $country = Country::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'status' => $request->status,
                ]
            );

            $country->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'Country']);

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($country->getMedia('image')->count()) {
                    $country->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $country->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $country->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Country $country)
    {
        $data[$this->itm] = $country;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['collectionIds'] = $country->collections()->pluck('collection_id')->toArray();
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $countries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($countries->count()) {
                $data[$this->itms] = $countries;
                $data['tnm'] = $this->pn;
                $data['rnm'] = $this->rpn;
                return view('admin.'.$this->rpn.'.sorting', $data);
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
            Country::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $countries = Country::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($countries->count()) {
                foreach ($countries as $key => $country) {
                    $country->update([
                        'id' => $country->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn.' sorting saved successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $countries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($countries->count()) {
                return Excel::download(new BrandExport($countries), 'countries-' . time() . '.xlsx');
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
            Excel::import(new BrandImport(), request()->file('file'));
            return $this->successMessage($this->pn.' file imported successfully.');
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
            $country = Country::find($request->id);
            if ($country) {
                if ($country->getMedia($request->media)->count()) {
                    $country->clearMediaCollection($request->media);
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
            $countries = Country::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($countries->get() as $country) {
                        if ($country->getMedia('image')->count()) {
                            $country->clearMediaCollection('image');
                        }
                    }
                    $countries->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $countries->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $countries->update([ 'status' => 'Inactive']);
                    return $this->successMessage($this->pn.' Status changed to Inactive successfully.');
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