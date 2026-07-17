<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Hash;

class SubscriberController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Subscriber";
        $this->pn = "Subscribers";
        $this->rpn = "subscribers";
        $this->itm = "subscriber";
        $this->itms = "subscribers";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $users = User::query()->whereHasRole(['subscriber']);

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $users->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $users->where('status', $request->status);
        }

        $users->orderBy('id', 'desc');

        return $users;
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
        return view('admin.'.$this->rpn.'.create', $data);
    }

    public function store(Request $request)
    {
        $fields = [
            'email' => 'required|string|email|unique:users,email,'.$request->id,
        ];

        if(!$request->id) {
            $fields['email'] = 'required|string|email';
        }
        $request->validate($fields);

        try {
            $inputs = [
                'email' => $request->email,
                'status' => $request->status,
            ];

            if(!$request->id) {
                $user = User::where('email', $request->email)->first();
            } else {
                $user = User::where('id', $request->id)->first();
            }

            if($user) {
                $user->update($inputs);
            } else {
                $user = User::create($inputs);
            }

            if (!$user->hasRole('subscriber')) {
                $user->addRole(9);
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(User $subscriber)
    {
        $data[$this->itm] = $subscriber;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $users = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($users->count()) {
                $data[$this->itms] = $users;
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
            User::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $users = User::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($users->count()) {
                foreach ($users as $key => $user) {
                    $user->update([
                        'id' => $user->id,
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
            $users = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($users->count()) {
                return Excel::download(new BrandExport($users), 'Brands-' . time() . '.xlsx');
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
            $user = User::find($request->id);
            if ($user) {
                if ($user->getMedia($request->media)->count()) {
                    $user->clearMediaCollection($request->media);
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
            $users = User::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($users->get() as $user) {
                        if ($user->getMedia('image')->count()) {
                            $user->clearMediaCollection('image');
                        }
                    }
                    $users->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $users->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $users->update([ 'status' => 'Inactive']);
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
