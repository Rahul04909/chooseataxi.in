<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profession;
use App\Models\State;
use App\Models\Country;
use App\Models\Product;
use App\Exports\DoctorExport;
use App\Imports\DoctorImport;
use Excel;

class DoctorController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Doctor";
        $this->pn = "Doctors";
        $this->rpn = "doctors";
        $this->itm = "doctor";
        $this->itms = "doctors";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $doctors = User::query()->whereHasRole(['doctor']);

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $doctors->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $doctors->where('status', $request->status);
        }

        $doctors->orderBy('id', 'desc');

        return $doctors;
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
        $data['products'] = Product::orderBy('name', 'asc')->get();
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
            'email' => 'required|string|email',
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
                $doctor = User::where('phone', $request->phone)->first();
            } else {
                $doctor = User::where('id', $request->id)->first();
            }

            if($request->email) {

                $checkRecord = User::whereNotNUll('email')->where('email', $request->email);

                if($doctor) {
                    $checkRecord->where('id', '!=', $doctor->id);
                }

                if($checkRecord->first()) {
                    unset($inputs['email']);
                }
            }

            if($doctor) {
                $doctor->update($inputs);
            } else {
                $doctor = User::create($inputs);
            }

            if (!$doctor->hasRole('doctor')) {
                $doctor->addRole(6);
            }

            $doctor->products()->syncWithPivotValues($request->product_ids, ['type' => 'User']);

            $inputs = [
                'user_id' => $doctor->id,
                'experience' => $request->experience ? (is_numeric($request->experience) ? $request->experience . ' Years' : $request->experience) : '',
                'languages' => $request->languages ?? 'English, Hindi',
                'fee' => $request->fee ?? 500,
                'tag_line' => $request->speciality ?? '',
                'speciality' => $request->speciality ?? '',
                'education' => $request->education ?? '',
                'about' => $request->description ?? '',
                'gender' => $request->gender ?? 'Male',
                'availability' => $request->availability ?? 'Monday to Friday: 9 AM to 4 PM',
                'email' => $request->profession_email ?? $doctor->email,
                'phone' => $request->profession_phone ?? $doctor->phone,
            ];

            if ($doctor->profession) {
                $doctor->profession->update($inputs);
                $profession = $doctor->profession;
            } else {
                $profession = Profession::create($inputs);
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($doctor->getMedia('image')->count()) {
                    $doctor->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $doctor->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $doctor->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(User $doctor)
    {
        $data[$this->itm] = $doctor;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['productIds'] = $doctor->products()->pluck('product_id')->toArray();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $doctors = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($doctors->count()) {
                $data[$this->itms] = $doctors;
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

            $doctors = User::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($doctors->count()) {
                foreach ($doctors as $key => $doctor) {
                    $doctor->update([
                        'id' => $doctor->id,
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
            $doctors = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($doctors->count()) {
                return Excel::download(new BrandExport($doctors), 'Brands-' . time() . '.xlsx');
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
            $doctor = User::find($request->id);
            if ($doctor) {
                if ($doctor->getMedia($request->media)->count()) {
                    $doctor->clearMediaCollection($request->media);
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
            $doctors = User::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($doctors->get() as $doctor) {
                        if ($doctor->getMedia('image')->count()) {
                            $doctor->clearMediaCollection('image');
                        }
                    }
                    $doctors->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $doctors->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $doctors->update([ 'status' => 'Inactive']);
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
