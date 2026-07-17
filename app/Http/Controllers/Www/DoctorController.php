<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Doctors');

        $doctors = User::query()->whereHasRole(['doctor']);

        if ($request->search) {
            $doctors->where(DB::raw("CONCAT(name)"), 'like', '%' . trim($request->search) . '%');
        }

        $data['doctors'] = $doctors->where('status', 'Active')->orderBy('position', 'asc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.doctors.pagination', $data)->render();
        } else {
            return getView('www.doctors.index', $data);
        }
    }


    public function show($slug)
    {
        $doctor = User::whereHasRole(['doctor'])->where(['slug' => $slug, 'status' => 'Active'])->first();
        if (empty($doctor)) {
            abort(404);
        }
        $data['doctor'] = $doctor;
        $data['user'] = auth()->user();

        return getView('www.doctors.show', $data);
    }
}
