<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Project;
use App\Exports\InvoiceExport;
use App\Imports\InvoiceImport;
use Excel;
use PDF;

class InvoiceController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Invoice";
        $this->pn = "Invoices";
        $this->rpn = "invoices";
        $this->itm = "invoice";
        $this->itms = "invoices";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $invoices = Invoice::getQuery();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $invoices->where(function ($query) use ($request) {
                $query->where('invoices.name', 'like', '%' . $request->search . '%')
                ->orWhere('projects.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.email', 'like', '%' . $request->search . '%')
                ->orWhere('users.phone', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $invoices->where('invoices.status', $request->status);
        }

        $invoices->orderBy('invoices.id', 'desc');

        return $invoices;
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
        $data['projects'] = Project::select('id', 'name')->orderBy('name', 'asc')->get();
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
        $request->validate([
            'name' => 'required|string|unique:invoices,name,' . $request->id,
        ]);
        try {
            $points = [];
            $subtotal = $gstAmount = 0;
            if (!empty($request->names)) {
                for ($i = 0; $i < count($request->names); $i++) {
                    if (!empty(trim($request->names[$i])) && !empty($request->amounts[$i])) {
                        $points[] = [
                            'name' => $request->names[$i],
                            'amount' => $request->amounts[$i],
                        ];
                        $subtotal += $request->amounts[$i];
                    }
                }
            }

            $total = $subtotal;

            if($request->tax) {
                $gstAmount = $total * $request->tax / 100;
                $total += $gstAmount;
            }

            if($request->discount) {
                $total -= $request->discount;
            }

            $inputs = [
                'project_id' => $request->project_id,
                'name' => $request->name,
                'subtotal' => $subtotal,
                'gst' => $request->gst ?? 0,
                'gst_amount' => $gstAmount ?? 0,
                'discount' => $request->discount ?? 0,
                'total' => $total,
                'points' => json_encode($points),
                'status' => $request->status
            ];

            if(!$request->id) {
                $inputs['invoice_no'] = getInvoiceNo();
            }

            $invoice = Invoice::updateOrCreate(
                ['id' => $request->id],
                $inputs
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($invoice->getMedia('image')->count()) {
                    $invoice->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $invoice->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $invoice->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Invoice $invoice)
    {
        $invoice->points = json_decode($invoice->points);

        $data[$this->itm] = $invoice;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['projects'] = Project::select('id', 'name')->orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function download($id)
    {
        $data['invoice'] = Invoice::where('id', $id)->first();
        if(!$data['invoice']) {
            return redirect()->back();
        }

        $data['invoice']->points = json_decode($data['invoice']->points);
        // return view('admin.' . $this->rpn . '.download', $data);
        $pdf = PDF::loadView('admin.' . $this->rpn . '.download', $data);
        return $pdf->download($data['invoice']->invoice_no . "-" . time() . ".pdf");
    }

    public function sorting(Request $request)
    {
        try {
            $invoices = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($invoices->count()) {
                $data[$this->itms] = $invoices;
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
            Invoice::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $invoices = Invoice::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($invoices->count()) {
                foreach ($invoices as $key => $invoice) {
                    $invoice->update([
                        'id' => $invoice->id,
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
            $invoices = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($invoices->count()) {
                return Excel::download(new InvoiceExport($invoices), 'Invoices-' . time() . '.xlsx');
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
            Excel::import(new InvoiceImport(), request()->file('file'));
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
            $invoice = Invoice::find($request->id);
            if ($invoice) {
                if ($invoice->getMedia($request->media)->count()) {
                    $invoice->clearMediaCollection($request->media);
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
            $invoices = Invoice::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($invoices->get() as $invoice) {
                        if ($invoice->getMedia('image')->count()) {
                            $invoice->clearMediaCollection('image');
                        }
                    }
                    $invoices->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $invoices->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $invoices->update([ 'status' => 'Inactive']);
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