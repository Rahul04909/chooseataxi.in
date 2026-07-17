<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Currency;
use App\Exports\CurrencyExport;
use App\Imports\CurrencyImport;
use Excel;

class CurrencyController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Currency";
        $this->pn = "Currencies";
        $this->rpn = "currencies";
        $this->itm = "currency";
        $this->itms = "currencies";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $currencies = Currency::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $currencies->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $currencies->where('status', $request->status);
        }

        $currencies->orderBy('name', 'asc');

        return $currencies;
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:currencies,name,'.$request->id,
        ]);
        try {
            $currency = Currency::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'symbol' => $request->symbol,
                    'code' => $request->code,
                    'exchange_rate' => $request->exchange_rate,
                    'base' => 'INR',
                    'base_rate' => 1,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($currency->getMedia('image')->count()) {
                    $currency->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $currency->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $currency->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Currency $currency)
    {
        $data[$this->itm] = $currency;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $currencies = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($currencies->count()) {
                $data[$this->itms] = $currencies;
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
            Currency::whereNotIn('id', $request->ids)->update(['position' => count($request->ids)+1]);

            $currencies = Currency::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($currencies->count()) {
                foreach ($currencies as $key => $currency) {
                    $currency->update([
                        'id' => $currency->id,
                        'position' => $key+1,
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
            $currencies = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($currencies->count()) {
                return Excel::download(new BrandExport($currencies), 'curre$currencies-' . time() . '.xlsx');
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
            $currency = Currency::find($request->id);
            if ($currency) {
                if ($currency->getMedia($request->media)->count()) {
                    $currency->clearMediaCollection($request->media);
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
            $currencies = Currency::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($currencies->get() as $currency) {
                        if ($currency->getMedia('image')->count()) {
                            $currency->clearMediaCollection('image');
                        }
                    }
                    $currencies->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $currencies->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $currencies->update([ 'status' => 'Inactive']);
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