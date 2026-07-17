<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Slider;
use Excel;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Slider";
        $this->pn = "Sliders";
        $this->rpn = "sliders";
        $this->itm = "slider";
        $this->itms = "sliders";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $sliders = Slider::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $sliders->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $sliders->where('status', $request->status);
        }

        $sliders->orderBy('id', 'desc');

        return $sliders;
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
        } catch (Exception $e) {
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
            'redirect' => 'required|string|in:Collection,Product,URL,None',
            'product_id' => 'required|numeric',
            'collection_id' => 'required|numeric',
            'url' => 'required|numeric',
        ];
        switch ($request->redirect) {
            case 'Collection':
                unset($fields['product_id'], $fields['url']);
                break;
            case 'Product':
                unset($fields['collection_id'], $fields['url']);
                break;
            case 'URL':
                unset($fields['product_id'], $fields['collection_id']);
                break;
            default:
                unset($fields['product_id'], $fields['collection_id'], $fields['url']);
                break;
        }
        $request->validate($fields);
        try {

            $slider = Slider::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'tag_line' => $request->tag_line,
                    'description' => $request->description,
                    'redirect' => $request->redirect,
                    'url' => $request->url,
                    'type' => $request->type,
                    'product_id' => $request->product_id,
                    'collection_id' => $request->collection_id,
                    'position' => $request->position ?? 0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('sm_image') && $request->file('sm_image')->isValid()) {
                if ($slider->getMedia('sm_image')->count()) {
                    $slider->clearMediaCollection('sm_image');
                }

                if (config('app.media_upload') == "s3") {
                    $slider->addMediaFromRequest('sm_image')->usingFileName(time() . '.' . $request->sm_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('sm_image', 's3');
                } else {
                    $slider->addMediaFromRequest('sm_image')->usingFileName(time() . '.' . $request->sm_image->extension())->toMediaCollection('sm_image');
                }
            }

            if ($request->hasFile('md_image') && $request->file('md_image')->isValid()) {
                if ($slider->getMedia('md_image')->count()) {
                    $slider->clearMediaCollection('md_image');
                }

                if (config('app.media_upload') == "s3") {
                    $slider->addMediaFromRequest('md_image')->usingFileName(time() . '.' . $request->md_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('md_image', 's3');
                } else {
                    $slider->addMediaFromRequest('md_image')->usingFileName(time() . '.' . $request->md_image->extension())->toMediaCollection('md_image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Slider $slider)
    {
        $data[$this->itm] = $slider;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $sliders = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($sliders->count()) {
                $data[$this->itms] = $sliders;
                $data['tnm'] = $this->pn;
                $data['rnm'] = $this->rpn;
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
            Slider::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $sliders = Slider::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($sliders->count()) {
                foreach ($sliders as $key => $slider) {
                    $slider->update([
                        'id' => $slider->id,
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
            $sliders = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if ($sliders->count()) {
                return Excel::download(new BrandExport($sliders), 'Brands-' . time() . '.xlsx');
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
            'id' => 'required|numeric',
            'media' => 'required|string',
        ]);

        try {
            $slider = Slider::find($request->id);
            if ($slider) {
                if ($slider->getMedia($request->media)->count()) {
                    $slider->clearMediaCollection($request->media);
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
            'ids' => 'required|array|min:1',
            'action' => 'required|string|in:Delete,Active,Inactive',
        ]);

        try {
            $sliders = Slider::whereIn('id', $request->ids)->where('type', 'Slider');
            switch ($request->action) {
                case 'Delete':
                    foreach ($sliders->get() as $slider) {
                        if ($slider->getMedia('sm_image')->count()) {
                            $slider->clearMediaCollection('sm_image');
                        }

                        if ($slider->getMedia('md_image')->count()) {
                            $slider->clearMediaCollection('md_image');
                        }

                    }
                    $sliders->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $sliders->update(['status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $sliders->update(['status' => 'Inactive']);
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