<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\UniqueNumber;
use App\Exports\EnquiryExport;
use App\Imports\EnquiryImport;
use Excel;

class SearchCabController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Search cab";
        $this->pn = "Search cabs";
        $this->rpn = "search-cabs";
        $this->itm = "enquiry";
        $this->itms = "enquiries";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $enquiries = Enquiry::getQuery();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $enquiries->where(function ($query) use ($request) {
                $query->where('users.name', 'like', '%' . $request->search . '%')
                ->orWhere('users.phone', 'like', '%' . $request->search . '%')
                ->orWhere('users.email', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $enquiries->where('enquiries.status', $request->status);
        }

        $enquiries->where('type', 'Search Cab')->orderBy('enquiries.id', 'desc');

        return $enquiries;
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
            // return $this->_getQuery($request)->toRawSql();
            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'))->onEachSide(1);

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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $inputs = [
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => $request->status,
            ];

            $enquiry = Enquiry::where('id', $request->id)->update(
                $inputs
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($enquiry->getMedia('image')->count()) {
                    $enquiry->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $enquiry->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $enquiry->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit($id)
    {
        $enquiry = Enquiry::where('id', $id)->first();

        $data[$this->itm] = $enquiry;
        $data['inputs'] = $enquiry->custom_data->inputs;
        $data['products'] = $enquiry->custom_data->products;

        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $enquiries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($enquiries->count()) {
                $data[$this->itms] = $enquiries;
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
            Enquiry::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $enquiries = Enquiry::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($enquiries->count()) {
                foreach ($enquiries as $key => $enquiry) {
                    $enquiry->update([
                        'id' => $enquiry->id,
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
            $enquiries = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($enquiries->count()) {
                return Excel::download(new BrandExport($enquiries), 'Brands-' . time() . '.xlsx');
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
            $enquiry = Enquiry::find($request->id);
            if ($enquiry) {
                if ($enquiry->getMedia($request->media)->count()) {
                    $enquiry->clearMediaCollection($request->media);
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
            $enquiries = Enquiry::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($enquiries->get() as $enquiry) {
                        if ($enquiry->getMedia('image')->count()) {
                            $enquiry->clearMediaCollection('image');
                        }
                    }
                    $enquiries->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $enquiries->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $enquiries->update([ 'status' => 'Inactive']);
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