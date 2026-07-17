<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Country;
use App\Models\Collection;
use App\Models\State;
use App\Exports\CityExport;
use App\Imports\CityImport;
use Excel;

class CityController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "City";
        $this->pn = "Cities";
        $this->rpn = "cities";
        $this->itm = "city";
        $this->itms = "cities";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $cities = City::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $cities->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $cities->where('status', $request->status);
        }

        $cities->whereHas('country', function ($query) {
            $query->where('country_id', 101);
        })->orderBy('name', 'asc');

        return $cities;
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

        $data['states'] = State::select('id', 'name')->where('country_id', 101)->orderBy('name', 'asc')->get();
        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();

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
            'name' => 'required|string',
        ]);
        try {
            $city = City::updateOrCreate(
                ['id' => $request->id],
                [
                    'state_id' => $request->state_id,
                    'name' => $request->name,
                    'status' => $request->status,
                ]
            );

            $city->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'City']);

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($city->getMedia('image')->count()) {
                    $city->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $city->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $city->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(City $city)
    {
        $data[$this->itm] = $city;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;

        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();

        $data['states'] = State::select('id', 'name')->where('country_id', @$city->state->country_id)->orderBy('name', 'asc')->get();
        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();

        $data['collectionIds'] = $city->collections()->pluck('collection_id')->toArray();

        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $cities = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($cities->count()) {
                $data[$this->itms] = $cities;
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
            City::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $cities = City::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($cities->count()) {
                foreach ($cities as $key => $city) {
                    $city->update([
                        'id' => $city->id,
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
            $cities = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($cities->count()) {
                return Excel::download(new BrandExport($cities), 'cities-' . time() . '.xlsx');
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
            $city = City::find($request->id);
            if ($city) {
                if ($city->getMedia($request->media)->count()) {
                    $city->clearMediaCollection($request->media);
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
            $cities = City::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($cities->get() as $city) {
                        if ($city->getMedia('image')->count()) {
                            $city->clearMediaCollection('image');
                        }
                    }
                    $cities->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $cities->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $cities->update([ 'status' => 'Inactive']);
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