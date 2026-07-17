<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserBusiness;
use App\Models\State;
use App\Models\Country;
use App\Exports\ClientExport;
use App\Imports\ClientImport;
use Excel;

class ClientController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Client";
        $this->pn = "Clients";
        $this->rpn = "clients";
        $this->itm = "client";
        $this->itms = "clients";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $clients = User::query()->whereHasRole(['client']);

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $clients->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $clients->where('status', $request->status);
        }

        $clients->orderBy('id', 'desc');

        return $clients;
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
        $data['states'] = State::select('id', 'name')->where('country_id', 101)->orderBy('name', 'asc')->get();
        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();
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
        $fields = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $request->id,
            'phone' => 'required|string|digits:10|unique:users,phone,' . $request->id,
            'business_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state_id' => 'required|numeric',
            'country_id' => 'required|numeric',
            'pin_code' => 'required|numeric',
            'gst_number' => 'nullable|string|max:255',
        ];

        if(!$request->id) {
            $fields['email'] = 'required|string|email';
            $fields['phone'] = 'required|string|digits:10';
        }
        $request->validate($fields);

        try {
            $inputs = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => $request->status,
            ];

            if(!$request->id) {
                $client = User::where('phone', $request->phone)->first();
            } else {
                $client = User::where('id', $request->id)->first();
            }

            if($request->email) {

                $checkRecord = User::whereNotNUll('email')->where('email', $request->email);

                if($client) {
                    $checkRecord->where('id', '!=', $client->id);
                }

                if($checkRecord->first()) {
                    unset($inputs['email']);
                }
            }

            if($client) {
                $client->update($inputs);
            } else {
                $client = User::create($inputs);
            }

            if (!$client->hasRole('client')) {
                $client->addRole(8);
            }

            $inputs = [
                'user_id' => $client->id,
                'name' => $request->business_name,
                'gst_number' => $request->gst_number,
                'address' => $request->address,
                'city' => $request->city,
                'state_id' => $request->state_id,
                'country_id' => $request->country_id,
                'pin_code' => $request->pin_code,
            ];

            if ($client->business) {
                $client->business->update($inputs);
                $business = $client->business;
            } else {
                $business = UserBusiness::create($inputs);
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($client->getMedia('image')->count()) {
                    $client->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $client->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $client->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(User $client)
    {
        $data[$this->itm] = $client;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['states'] = State::select('id', 'name')->where('country_id', 101)->orderBy('name', 'asc')->get();
        $data['countries'] = Country::select('id', 'name')->where('id', 101)->orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $clients = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($clients->count()) {
                $data[$this->itms] = $clients;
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
            User::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $clients = User::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($clients->count()) {
                foreach ($clients as $key => $client) {
                    $client->update([
                        'id' => $client->id,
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
            $clients = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($clients->count()) {
                return Excel::download(new BrandExport($clients), 'Brands-' . time() . '.xlsx');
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
            $client = User::find($request->id);
            if ($client) {
                if ($client->getMedia($request->media)->count()) {
                    $client->clearMediaCollection($request->media);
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
            $clients = User::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($clients->get() as $client) {
                        if ($client->getMedia('image')->count()) {
                            $client->clearMediaCollection('image');
                        }
                    }
                    $clients->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $clients->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $clients->update([ 'status' => 'Inactive']);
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
