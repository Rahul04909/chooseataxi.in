<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Country;
use App\Models\Collection;
use App\Exports\StateExport;
use App\Imports\StateImport;
use Excel;

class StateController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "State";
        $this->pn = "States";
        $this->rpn = "states";
        $this->itm = "state";
        $this->itms = "states";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $states = State::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $states->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $states->where('status', $request->status);
        }

        $states->where('country_id', 101)->orderBy('name', 'asc');

        return $states;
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
        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();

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
            'name' => 'required|string|unique:states,name,'.$request->id,
        ]);
        try {
            $state = State::updateOrCreate(
                ['id' => $request->id],
                [
                    'country_id' => $request->country_id,
                    'name' => $request->name,
                    'status' => $request->status,
                ]
            );

            $state->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'State']);

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($state->getMedia('image')->count()) {
                    $state->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $state->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $state->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(State $state)
    {
        $data[$this->itm] = $state;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;

        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();

        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();

        $data['collectionIds'] = $state->collections()->pluck('collection_id')->toArray();

        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $states = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($states->count()) {
                $data[$this->itms] = $states;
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
            State::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $states = State::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($states->count()) {
                foreach ($states as $key => $state) {
                    $state->update([
                        'id' => $state->id,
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
            $states = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($states->count()) {
                return Excel::download(new StateExport($states), 'states-' . time() . '.xlsx');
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
            Excel::import(new StateImport(), request()->file('file'));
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
            $state = State::find($request->id);
            if ($state) {
                if ($state->getMedia($request->media)->count()) {
                    $state->clearMediaCollection($request->media);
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
            $states = State::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($states->get() as $state) {
                        if ($state->getMedia('image')->count()) {
                            $state->clearMediaCollection('image');
                        }
                    }
                    $states->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $states->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $states->update([ 'status' => 'Inactive']);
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

    public function listByCountryId(Request $request)
    {
        $request->validate([
            'country_id' => 'required|numeric',
        ]);
        try {
            $data['states'] = State::select('id', 'name')->where('country_id', $request->country_id)->orderBy('name', 'asc')->get();

            return $this->success($data, 'States listing.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}