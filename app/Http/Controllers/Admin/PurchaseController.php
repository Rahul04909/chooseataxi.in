<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\User;
use App\Exports\PurchaseExport;
use App\Imports\PurchaseImport;
use Excel;

class PurchaseController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Purchase";
        $this->pn = "Purchases";
        $this->rpn = "purchases";
        $this->itm = "purchase";
        $this->itms = "purchases";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $purchases = Purchase::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $purchases->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $purchases->where('status', $request->status);
        }

        $purchases->orderBy('id', 'desc');

        return $purchases;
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
        $data['vendors'] =  User::select('id', 'name')->whereHasRole(['vendor'])->get();
        $data['products'] =  Product::select('id', 'name')->get();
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
            'name' => 'required|string',
            'invoice_no' => 'required|string|unique:purchases,invoice_no,'.$request->id,
            'invoice_date' => 'required|string',
            'invoice_time' => 'required|string',
            'subtotal' => 'required|string',
            'total' => 'required|string',
            'due_date' => 'required|string',
            'due_time' => 'required|string',
            'payment_mode' => 'required|string|in:Cash,NEFT,UPI,Cheque',
            'type' => 'required|string|in:Purchased,Returned',
            'vendor_id' => 'required|numeric',
            'product_id' => 'required|array|min:1',
            'cost' => 'required|array|min:1',
            'mrp' => 'required|array|min:1',
            'quantity' => 'required|array|min:1',
        ]);
        try {
            $purchase = Purchase::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'note' => $request->note,
                    'invoice_no' => $request->invoice_no,
                    'invoice_date' => $request->invoice_date,
                    'invoice_time' => $request->invoice_time,
                    'subtotal' => $request->subtotal,
                    'gst_value' => $request->gst_value??0,
                    'gst_amount' => $request->gst_amount??0,
                    'total' => $request->total,
                    'paid_amount' => $request->paid_amount??0,
                    'due_amount' => $request->due_amount??0,
                    'due_date' => $request->due_date,
                    'due_time' => $request->due_time,
                    'payment_mode' => $request->payment_mode,
                    'type' => $request->type,
                    'vendor_id' => $request->vendor_id,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($purchase->getMedia('image')->count()) {
                    $purchase->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $purchase->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $purchase->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }
            if ($request->id > 0) {
                ProductInventory::where('purchase_id', $request->id)->delete();
            }

            for ($i=0; $i < count($request->product_id); $i++) {
                if($request->cost[$i] && $request->mrp[$i] && $request->quantity[$i]) {
                    $product = Product::where('id', $request->product_id)->first();
                }
                if($product) {
                    if($product->inventory) {
                        $averageCost = ($request->cost[$i] *  $request->quantity[$i] + $product->inventory->cost * $product->inventory->quantity)/ ($request->quantity[$i]+$product->inventory->quantity);
                    } else {
                        $averageCost = $request->cost[$i];
                    }
                    $availableStock = $product->inventory ? $product->inventory->quantity + $request->quantity[$i] : $request->quantity[$i];
                    $inputs = [
                        'purchase_id' => $purchase->id,
                        'product_id' => $request->product_id[$i],
                        'type' => $purchase->type,
                        'cost' => $request->cost[$i],
                        'mrp' => $request->mrp[$i],
                        'quantity' => $request->quantity[$i],
                        'previous_cost' => $product->inventory ? $product->inventory->cost : $request->cost[$i],
                        'previous_quantity' => $product->inventory ? $product->inventory->quantity : $request->quantity[$i],
                        'available_stock' => $availableStock,
                        'average_cost' => $averageCost,
                        'name' => $product->name,
                        'description' => "Article No: ".$product->article_no.'<br>SKU: '.$product->sku,
                    ];
                    ProductInventory::create($inputs);
                    $product->stock = $availableStock;
                    $product->save();
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Purchase $purchase)
    {
        $data[$this->itm] = $purchase;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['vendors'] =  User::select('id', 'name')->whereHasRole(['vendor'])->get();
        $data['products'] =  Product::select('id', 'name')->get();
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $purchases = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($purchases->count()) {
                $data[$this->itms] = $purchases;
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
            Purchase::whereNotIn('id', $request->ids)->update(['position' => count($request->ids)+1]);

            $purchases = Purchase::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($purchases->count()) {
                foreach ($purchases as $key => $purchase) {
                    $purchase->update([
                        'id' => $purchase->id,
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
            $purchases = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($purchases->count()) {
                return Excel::download(new BrandExport($purchases), 'Brands-' . time() . '.xlsx');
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
            $purchase = Purchase::find($request->id);
            if ($purchase) {
                if ($purchase->getMedia($request->media)->count()) {
                    $purchase->clearMediaCollection($request->media);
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
            $purchases = Purchase::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($purchases->get() as $purchase) {
                        if ($purchase->getMedia('image')->count()) {
                            $purchase->clearMediaCollection('image');
                        }
                    }
                    $purchases->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $purchases->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $purchases->update([ 'status' => 'Inactive']);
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
