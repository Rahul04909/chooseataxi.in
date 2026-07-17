<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Discount;
use App\Models\User;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Role;
use App\Exports\DiscountExport;
use App\Imports\DiscountImport;
use Excel;
use Carbon\Carbon;

class DiscountController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Discount";
        $this->pn = "Discounts";
        $this->rpn = "discounts";
        $this->itm = "discount";
        $this->itms = "discounts";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $discounts = Discount::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $discounts->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $discounts->where('status', $request->status);
        }

        $discounts->orderBy('id', 'desc');

        return $discounts;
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
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        $data['users'] = User::orderBy('name', 'asc')->get();
        $data['roles'] = Role::orderBy('name', 'asc')->get();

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
            'name' => 'required|string|unique:discounts,name,'.$request->id,
        ]);
        try {
            $discount = Discount::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'code' => $request->code,
                    'type' => $request->type,
                    'applied_to' => $request->applied_to,
                    'value' => $request->value,
                    'up_to_value' => $request->up_to_value,
                    'requirements' => $request->requirements,
                    'requirements_value' => $request->requirements_value,
                    'eligibility' => $request->eligibility,
                    'usage_limit' => $request->usage_limit,
                    'user_limit' => $request->user_limit,
                    'start_date' => $request->start_date,
                    'start_time' => $request->start_time,
                    'end_date' => $request->end_date,
                    'end_time' => $request->end_time,
                    'position' => $request->position ?? 0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($discount->getMedia('image')->count()) {
                    $discount->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $discount->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $discount->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            $discount->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'Collection']);

            $discount->users()->syncWithPivotValues($request->user_ids, ['type' => 'User']);

            $discount->roles()->syncWithPivotValues($request->role_ids, ['type' => 'Role']);

            $discount->products()->syncWithPivotValues($request->product_ids, ['type' => 'Product']);

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Discount $discount)
    {
        $data[$this->itm] = $discount;

        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        $data['users'] = User::orderBy('name', 'asc')->get();
        $data['roles'] = Role::orderBy('name', 'asc')->get();

        $data['collectionIds'] = $discount->collections()->pluck('option_id')->toArray();
        $data['userIds'] = $discount->users()->pluck('option_id')->toArray();
        $data['roleIds'] = $discount->roles()->pluck('option_id')->toArray();
        $data['productIds'] = $discount->products()->pluck('option_id')->toArray();

        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $discounts = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($discounts->count()) {
                $data[$this->itms] = $discounts;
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
            Discount::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $discounts = Discount::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($discounts->count()) {
                foreach ($discounts as $key => $discount) {
                    $discount->update([
                        'id' => $discount->id,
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
            $discounts = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($discounts->count()) {
                return Excel::download(new BlogExport($discounts), 'discounts-' . time() . '.xlsx');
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
            Excel::import(new BlogImport(), request()->file('file'));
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
            $discount = Discount::find($request->id);
            if ($discount) {
                if ($discount->getMedia($request->media)->count()) {
                    $discount->clearMediaCollection($request->media);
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
            $discounts = Discount::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($discounts->get() as $discount) {
                        if ($discount->getMedia('image')->count()) {
                            $discount->clearMediaCollection('image');
                        }
                    }
                    $discounts->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $discounts->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $discounts->update([ 'status' => 'Inactive']);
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