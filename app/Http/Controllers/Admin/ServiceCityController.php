<?php
namespace App\Http\Controllers\Admin;

use App\Exports\ServiceCityExport;
use App\Http\Controllers\Controller;
use App\Imports\ServiceCityImport;
use App\Models\ServiceCity;
use Excel;
use Illuminate\Http\Request;

class ServiceCityController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn   = "Service city";
        $this->pn   = "Service cities";
        $this->rpn  = "service-cities";
        $this->itm  = "serviceCity";
        $this->itms = "serviceCities";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $serviceCities = ServiceCity::query();

        if (! empty($request->search)) {
            $request->search = trim($request->search);
            $serviceCities->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (! empty($request->status)) {
            $serviceCities->where('status', $request->status);
        }

        $serviceCities->orderBy('id', 'desc');

        return $serviceCities;
    }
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

            $data[$this->itms] = $this->_getQuery($request)->paginate($request->limit ? $request->limit : config('app.records_limit'));

            $data['totalRecords'] = $this->_getQuery($request)->count();

            if (request()->ajax() && $request->ax) {
                return view('admin.' . $this->rpn . '.pagination', $data)->render();
            } else {
                return view('admin.' . $this->rpn . '.index', $data);
            }
        } catch (Exception $e) {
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
        $request->validate([
            'name' => 'required|string|unique:service_cities,name,' . $request->id,
        ]);
        try {
            $serviceCity = ServiceCity::updateOrCreate(
                ['id' => $request->id],
                [
                    'name'        => $request->name,
                    'tag_line'    => $request->tag_line,
                    'allow_api'   => $request->allow_api,
                    'description' => $request->description,
                    'position'    => $request->position ?? 0,
                    'status'      => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($serviceCity->getMedia('image')->count()) {
                    $serviceCity->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $serviceCity->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $serviceCity->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(ServiceCity $serviceCity)
    {
        $data[$this->itm] = $serviceCity;
        $data['tnm']      = strtolower($this->sn);
        $data['rnm']      = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $serviceCities = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($serviceCities->count()) {
                $data[$this->itms] = $serviceCities;
                $data['tnm']       = $this->pn;
                $data['rnm']       = $this->rpn;
                return view('admin.' . $this->rpn . '.sorting', $data);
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
            ServiceCity::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $serviceCities = ServiceCity::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($serviceCities->count()) {
                foreach ($serviceCities as $key => $serviceCity) {
                    $serviceCity->update([
                        'id'       => $serviceCity->id,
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
            $serviceCities = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($serviceCities->count()) {
                return Excel::download(new ServiceCityExport($serviceCities), 'ServiceCitys-' . time() . '.xlsx');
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
            Excel::import(new ServiceCityImport(), request()->file('file'));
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
            $serviceCity = ServiceCity::find($request->id);
            if ($serviceCity) {
                if ($serviceCity->getMedia($request->media)->count()) {
                    $serviceCity->clearMediaCollection($request->media);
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
            $serviceCities = ServiceCity::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($serviceCities->get() as $serviceCity) {
                        if ($serviceCity->getMedia('image')->count()) {
                            $serviceCity->clearMediaCollection('image');
                        }
                    }
                    $serviceCities->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $serviceCities->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $serviceCities->update(['status' => 'Inactive']);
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