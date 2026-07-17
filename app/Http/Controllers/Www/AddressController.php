<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Address;
use App\Models\Country;
use App\Models\State;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Delivery Addresses');

        $addresses = Address::query();

        $data['addresses'] = $addresses->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.addresses.pagination', $data)->render();
        } else {
            return view('www.addresses.index', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate(Address::rules($request));

        try {
            $userId = auth()->id();
            $inputs = Address::inputs($request, $userId);
            if($request->id) {
                $address = Address::where(['user_id' => $userId, 'id' => $request->id])->first();
                if(!$address) {
                    return $this->error("Sorry! Address not found.");
                }
                $address->update($inputs);
            } else {
                $address = Address::create(Address::inputs($request, $userId));
            }
            return $this->successMessage('Address saved successfully');
        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $data['countries'] = Country::select('id', 'name')->where('status', 'Active')->orderBy('name', 'asc')->get();
            $data['states'] = State::select('id', 'name')->where('status', 'Active')->where('country_id', 101)->orderBy('name', 'asc')->get();
            $data['address'] = Address::where(['user_id' => auth()->id(), 'id' => $id])->first();
            $data['submit'] = true;
            if(!$data['address']) {
                return $this->error("Sorry! Address not found.");
            }
            return $this->successMessage(view('www.addresses.form', $data)->render());
        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Address::where(['user_id' => auth()->id(), 'id' => $id])->delete();
            return $this->successMessage('Address deleted successfully');
        } catch(\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
