<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Collection;
use App\Models\Product;
use App\Exports\SliderExport;
use App\Imports\SliderImport;
use Excel;

class MediaCentreController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Media Centre";
        $this->pn = "Media Centres";
        $this->rpn = "media-centres";
        $this->itm = "mediaCentre";
        $this->itms = "mediaCentres";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $mediaCentres = Slider::query()->where('type', 'Media Centre');

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $mediaCentres->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $mediaCentres->where('status', $request->status);
        }

        $mediaCentres->orderBy('id', 'desc');

        return $mediaCentres;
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
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products'] = Product::orderBy('name', 'asc')->get();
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
        $fields = [
            'name' => 'required|string|unique:sliders,name,' . $request->id,
        ];
        $request->validate($fields);
        try {

            $mediaCentre = Slider::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'tag_line' => $request->tag_line,
                    'description' => $request->description,
                    'redirect' => $request->redirect ?? 'None',
                    'url' => $request->url,
                    'product_id' => $request->product_id,
                    'collection_id' => $request->collection_id,
                    'position' => $request->position ?? 0,
                    'type' => 'Media Centre',
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($mediaCentre->getMedia('image')->count()) {
                    $mediaCentre->clearMediaSlider('image');
                }

                if (config('app.media_upload') == "s3") {
                    $mediaCentre->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $mediaCentre->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Slider $mediaCentre)
    {
        $data[$this->itm] = $mediaCentre;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $mediaCentres = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($mediaCentres->count()) {
                $data[$this->itms] = $mediaCentres;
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
            Slider::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $mediaCentres = Slider::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($mediaCentres->count()) {
                foreach ($mediaCentres as $key => $mediaCentre) {
                    $mediaCentre->update([
                        'id' => $mediaCentre->id,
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
            $mediaCentres = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($mediaCentres->count()) {
                return Excel::download(new BrandExport($mediaCentres), 'Brands-' . time() . '.xlsx');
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
            $mediaCentre = Slider::find($request->id);
            if ($mediaCentre) {
                if ($mediaCentre->getMedia($request->media)->count()) {
                    $mediaCentre->clearMediaSlider($request->media);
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
            $mediaCentres = Slider::whereIn('id', $request->ids)->where('type', 'Media Centre');
            switch ($request->action) {
                case 'Delete':
                    foreach ($mediaCentres->get() as $mediaCentre) {
                        if ($mediaCentre->getMedia('image')->count()) {
                            $mediaCentre->clearMediaSlider('image');
                        }
                    }
                    $mediaCentres->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $mediaCentres->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $mediaCentres->update([ 'status' => 'Inactive']);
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
