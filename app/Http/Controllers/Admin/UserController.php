<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderPayment;
use App\Models\Plan;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPlan;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;
    public $type;

    public function __construct()
    {
        $this->segment = request()->segment(1);

        if ($this->segment == "partners") {
            $this->sn   = "Partner";
            $this->pn   = "Partners";
            $this->rpn  = "partners";
            $this->type = "partner";
        } else {
            $this->sn   = "User";
            $this->pn   = "Users";
            $this->rpn  = "users";
            $this->type = "";
        }

        $this->itm  = "user";
        $this->itms = "users";

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $users = User::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $users->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $users->where('status', $request->status);
        }

        $users->where('id', '!=', 1);

        if ($this->type) {
            $users->whereHasRole([$this->type])->whereNotNull('aadhar_card_number')->whereNotNull('driving_license_number')->orderBy('updated_at', 'asc');
        } else {
            $users->orderBy('id', 'desc');
        }

        return $users;
    }
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            dataImport();
            $data['tnm']  = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm']  = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.users.pagination', $data)->render();
            } else {
                return view('admin.users.index', $data);
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function create()
    {
        $data['tnm']   = strtolower($this->sn);
        $data['rnm']   = $this->rpn;
        $data['roles'] = Role::orderBy('name', 'asc')->get();
        return view('admin.users.create', $data);
    }

    public function store(Request $request)
    {
        $fields = [
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $request->id,
            'phone' => 'required|string|digits:10|unique:users,phone,' . $request->id,
        ];

        if (! $request->id) {
            $fields['email'] = 'required|string|email';
            $fields['phone'] = 'required|string|digits:10';
        }
        $request->validate($fields);

        try {
            $inputs = [
                'name'                   => $request->name,
                'email'                  => $request->email,
                'phone'                  => $request->phone,
                'driving_license_number' => $request->driving_license_number,
                'aadhar_card_number'     => $request->aadhar_card_number,
                'status'                 => $request->status,
                'verify'                 => $request->verify,
                'block'                  => $request->block,
                'locked'                 => $request->locked,
            ];

            if (! $request->id) {
                $user = User::where('phone', $request->phone)->first();
            } else {
                $user = User::where('id', $request->id)->first();
            }

            $oldWallet    = $user->wallet;
            $user->wallet = $request->wallet + $user->wallet;

            if ($request->password) {
                $user->password = Hash::make($request->password);
            }

            $user->save();
            if ($request->wallet) {
                OrderPayment::create([
                    'payment_id'       => getPaymentId(),
                    'user_id'          => $user->id,
                    'payment_order_id' => getOrderId(),
                    'amount'           => $request->wallet,
                    'status'           => "Processed",
                    'payment_mode'     => "Manual",
                    'description'      => "New Wallet Amount: <b>" . ($user->wallet) . "</b><br>Old Wallet Amount: <b>" . $oldWallet . '<br> ' . $request->comment,
                    'system_data'      => json_encode($_SERVER),
                    'type'             => 'Wallet',
                ]);
            }

            if ($request->email) {

                $checkRecord = User::whereNotNUll('email')->where('email', $request->email);

                if ($user) {
                    $checkRecord->where('id', '!=', $user->id);
                }

                if ($checkRecord->first()) {
                    unset($inputs['email']);
                }
            }

            if ($user) {
                $user->update($inputs);
            } else {
                $user = User::create($inputs);
            }

            if ($request->role_ids) {
                $user->roles()->sync($request->role_ids);
            } else {
                $user->roles()->delete();
            }

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($user->getMedia('image')->count()) {
                    $user->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $user->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            if ($request->hasFile('aadhar_card_image') && $request->file('aadhar_card_image')->isValid()) {
                if ($user->getMedia('aadhar_card_image')->count()) {
                    $user->clearMediaCollection('aadhar_card_image');
                }

                if (config('app.media_upload') == "s3") {
                    $user->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image', 's3');
                } else {
                    $user->addMediaFromRequest('aadhar_card_image')->usingFileName(time() . '.' . $request->aadhar_card_image->extension())->toMediaCollection('aadhar_card_image');
                }
            }

            if ($request->hasFile('aadhar_card_image2') && $request->file('aadhar_card_image2')->isValid()) {
                if ($user->getMedia('aadhar_card_image2')->count()) {
                    $user->clearMediaCollection('aadhar_card_image2');
                }

                if (config('app.media_upload') == "s3") {
                    $user->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('aadhar_card_image2', 's3');
                } else {
                    $user->addMediaFromRequest('aadhar_card_image2')->usingFileName(time() . '.' . $request->aadhar_card_image2->extension())->toMediaCollection('aadhar_card_image2');
                }
            }

            if ($request->hasFile('driving_license_image') && $request->file('driving_license_image')->isValid()) {
                if ($user->getMedia('driving_license_image')->count()) {
                    $user->clearMediaCollection('driving_license_image');
                }

                if (config('app.media_upload') == "s3") {
                    $user->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('driving_license_image', 's3');
                } else {
                    $user->addMediaFromRequest('driving_license_image')->usingFileName(time() . '.' . $request->driving_license_image->extension())->toMediaCollection('driving_license_image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {
        $user                  = User::find($id);
        $data[$this->itm]      = $user;
        $data['tnm']           = strtolower($this->sn);
        $data['rnm']           = $this->rpn;
        $data['roles']         = Role::orderBy('name', 'asc')->get();
        $data['roleIds']       = $user->roles->pluck('id')->toArray();
        $conditions['user_id'] = $user->id;
        $data['drivers']       = User::getDrivers(new Request(), $conditions)->get();

        $data['plans']      = Plan::select('id', 'name', 'amount', 'tag_line', 'description', 'days')->where('status', 'Active')->orderBy('id', 'asc')->get();
        $data['activePlan'] = $user->plan;

        return view('admin.users.edit', $data);
    }

    public function activePlan(Request $request)
    {
        $request->validate([
            'id'   => 'required|numeric',
            'days' => 'required|string',
        ]);

        try {
            $user                = User::find($request->id);
            $user->subscribed_at = \Carbon\Carbon::now()->addDays((int) $request->days)->format('Y-m-d H:i:s');
            $user->save();
            $plan = Plan::where('days', $request->days)->first();
            if ($plan) {
                $inputs = [
                    'user_id'    => $user->id,
                    'name'       => $plan->name,
                    'tag_line'   => $plan->tag_line,
                    'amount'     => $plan->amount,
                    'days'       => $plan->days,
                    'started_at' => now()->format('Y-m-d H:i:s'),
                    'expired_at' => $user->subscribed_at,
                ];
                $userPlan = UserPlan::where('user_id', $user->id)->first();
                if ($userPlan) {
                    $userPlan->update($inputs);
                } else {
                    UserPlan::create($inputs);
                }
            }
            return $this->successMessage('Plan activated successfully.');

        } catch (SignatureVerificationError $e) {
            return $this->error($e->getMessage());
        }
    }

    public function sorting(Request $request)
    {
        try {
            $users = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($users->count()) {
                $data[$this->itms] = $users;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.users.sorting', $data);
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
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

            $users = User::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($users->count()) {
                foreach ($users as $key => $user) {
                    $user->update([
                        'id'       => $user->id,
                        'position' => $key + 1,
                    ]);
                }
            }

            return $this->successMessage($this->pn . ' sorting saved successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function export(Request $request)
    {
        try {
            $users = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($users->count()) {
                return Excel::download(new BrandExport($users), 'Brands-' . time() . '.xlsx');
            } else {
                return redirect()->back();
            }
        } catch (Exception $e) {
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
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function media(Request $request)
    {
        $request->validate([
            'id'    => 'required|numeric',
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
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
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
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $users->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $users->update(['status' => 'Inactive']);
                    return $this->successMessage($this->pn . ' Status changed to Inactive successfully.');
                    break;
                default:
                    return $this->error('Sorry! Something went wrong.');
                    break;
            }
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

}
