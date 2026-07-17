<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderPayment;
use Excel;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Payment";
        $this->pn   = "Payments";
        $this->rpn  = "payments";
        $this->itm  = "payment";
        $this->itms = "payments";
    }

    /**
     * Base query
     */
    protected function _getQuery(Request $request)
    {
        $payments = OrderPayment::query();

        if (!empty($request->search)) {
            $search = trim($request->search);
            $payments->where(function ($query) use ($search) {
                $query->where('amount', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%")

                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })

                ->orWhereHas('order', function ($q) use ($search) {
                    $q->where('order_no', 'like', "%{$search}%");
                });
            });
        }

        if (!empty($request->type)) {
            $payments->where('type', $request->type);
        }

        if (!empty($request->status)) {
            $payments->where('status', $request->status);
        }

        return $payments->orderBy('id', 'desc');
    }

    /**
     * List payments
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
        ]);

        try {
            $data['tnm']  = $this->pn;
            $data['btnm'] = $this->sn;
            $data['rnm']  = $this->rpn;

            $data[$this->itms] = $this->_getQuery($request)
                ->paginate($request->limit ?? config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if ($request->ajax() && $request->ax) {
                return view('admin.payments.pagination', $data)->render();
            }

            return view('admin.payments.index', $data);

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Create payment
     */
    public function create()
    {
        return view('admin.payments.create', [
            'tnm' => strtolower($this->sn),
            'rnm' => $this->rpn,
        ]);
    }

    /**
     * Store / Update payment
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:payments,name,' . $request->id,
        ]);

        try {
            // $payment = OrderPayment::updateOrCreate(
            //     ['id' => $request->id],
            //     [
            //         'name'        => $request->name,
            //         'description' => $request->description,
            //         'type'        => $request->type ?? 'Manual',
            //         'status'      => $request->status,
            //     ]
            // );

            // if ($request->hasFile('image') && $request->file('image')->isValid()) {
            //     $payment->clearMediaCollection('image');

            //     $payment->addMediaFromRequest('image')
            //         ->usingFileName(time() . '.' . $request->image->extension())
            //         ->toMediaCollection('image');
            // }

            return $this->successMessage(
                $this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.'
            );

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Edit payment
     */
    public function edit(Payment $payment)
    {
        return view('admin.payments.edit', [
            'payment' => $payment,
            'tnm'     => strtolower($this->sn),
            'rnm'     => $this->rpn,
        ]);
    }

    /**
     * Bulk action
     */
    public function action(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array|min:1',
            'action' => 'required|in:Delete,Active,Inactive',
        ]);

        try {
            $payments = OrderPayment::whereIn('id', $request->ids);

            match ($request->action) {
                'Delete' => $payments->each(fn ($p) => $p->clearMediaCollection('image'))
                                     ->forceDelete(),
                'Active' => $payments->update(['status' => 'Active']),
                'Inactive' => $payments->update(['status' => 'Inactive']),
            };

            return $this->successMessage($this->pn . ' action completed successfully.');

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
