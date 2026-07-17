<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Hash;

class SubAdminController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Sub Admin";
        $this->pn = "Sub Admins";
        $this->rpn = "sub-admins";
        $this->itm = "subAdmin";
        $this->itms = "subAdmins";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $subAdmins = User::query()->whereHasRole(['sub-admin']);

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $subAdmins->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $subAdmins->where('status', $request->status);
        }

        $subAdmins->orderBy('id', 'desc');

        return $subAdmins;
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
        return view('admin.' . $this->rpn . '.create', $data);
    }

    public function store(Request $request)
    {
        $fields = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $request->id,
            'phone' => 'required|string|digits:10|unique:users,phone,' . $request->id,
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
                $subAdmin = User::where('phone', $request->phone)->first();
            } else {
                $subAdmin = User::where('id', $request->id)->first();
            }

            if($request->email) {

                $checkRecord = User::whereNotNUll('email')->where('email', $request->email);

                if($subAdmin) {
                    $checkRecord->where('id', '!=', $subAdmin->id);
                }

                if($checkRecord->first()) {
                    unset($inputs['email']);
                }
            }

            if($subAdmin) {
                $subAdmin->update($inputs);
            } else {
                $subAdmin = User::create($inputs);
            }

            if (!$subAdmin->hasRole('sub-admin')) {
                $subAdmin->addRole(2);
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($subAdmin->getMedia('image')->count()) {
                    $subAdmin->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $subAdmin->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $subAdmin->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(User $subAdmin)
    {
        $data[$this->itm] = $subAdmin;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $subAdmins = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($subAdmins->count()) {
                $data[$this->itms] = $subAdmins;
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

            $subAdmins = User::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($subAdmins->count()) {
                foreach ($subAdmins as $key => $subAdmin) {
                    $subAdmin->update([
                        'id' => $subAdmin->id,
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
            $subAdmins = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($subAdmins->count()) {
                return Excel::download(new BrandExport($subAdmins), 'Brands-' . time() . '.xlsx');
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
            $subAdmin = User::find($request->id);
            if ($subAdmin) {
                if ($subAdmin->getMedia($request->media)->count()) {
                    $subAdmin->clearMediaCollection($request->media);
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
            $subAdmins = User::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($subAdmins->get() as $subAdmin) {
                        if ($subAdmin->getMedia('image')->count()) {
                            $subAdmin->clearMediaCollection('image');
                        }
                    }
                    $subAdmins->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $subAdmins->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $subAdmins->update([ 'status' => 'Inactive']);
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
