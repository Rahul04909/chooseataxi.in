<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\Product;
use App\Exports\CollectionExport;
use App\Imports\CollectionImport;
use Excel;

class CollectionController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Trip Type";
        $this->pn = "Trip Types";
        $this->rpn = "collections";
        $this->itm = "collection";
        $this->itms = "collections";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $collections = Collection::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $collections->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $collections->where('status', $request->status);
        }

        $collections->orderBy('id', 'desc');

        return $collections;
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
        $data['products'] = Product::orderBy('name', 'asc')->get();
        $data[$this->itms] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();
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
            'name' => 'required|string|unique:brands,name,' . $request->id,
        ]);
        try {
            $collection = Collection::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'menu_name' => $request->menu_name ?? $request->name,
                    'parent_id' => $request->parent_id,
                    'tag_line' => $request->tag_line,
                    'description' => $request->description,
                    'position' => $request->position ?? 0,
                    'meta_title' => $request->meta_title ?? $request->name,
                    'meta_keywords' => $request->meta_keywords,
                    'meta_description' => $request->meta_description,
                    'user_id' => auth()->user()->id,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($collection->getMedia('image')->count()) {
                    $collection->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $collection->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $collection->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            if ($request->hasFile('icon_image') && $request->file('icon_image')->isValid()) {
                if ($collection->getMedia('icon_image')->count()) {
                    $collection->clearMediaCollection('icon_image');
                }

                if (config('app.media_upload') == "s3") {
                    $collection->addMediaFromRequest('icon_image')->usingFileName(time() . '.' . $request->icon_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('icon_image', 's3');
                } else {
                    $collection->addMediaFromRequest('icon_image')->usingFileName(time() . '.' . $request->icon_image->extension())->toMediaCollection('icon_image');
                }
            }

            if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
                if ($collection->getMedia('banner_image')->count()) {
                    $collection->clearMediaCollection('banner_image');
                }

                if (config('app.media_upload') == "s3") {
                    $collection->addMediaFromRequest('banner_image')->usingFileName(time() . '.' . $request->banner_image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('banner_image', 's3');
                } else {
                    $collection->addMediaFromRequest('banner_image')->usingFileName(time() . '.' . $request->banner_image->extension())->toMediaCollection('banner_image');
                }
            }

            $collection->products()->syncWithPivotValues($request->product_ids, ['type' => 'Collection']);

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Collection $collection)
    {
        $data[$this->itm] = $collection;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        $data['productIds'] = $collection->products()->pluck('product_id')->toArray();
        $data['products'] = Product::orderBy('name', 'asc')->get();
        $data[$this->itms] = Collection::whereNull('parent_id')->where('id', '!=', $collection->id)->orderBy('name', 'asc')->get();
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $collections = Collection::orderBy('position', 'asc')->get();

            if($collections->count()) {
                $data[$this->itms] = $collections;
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
            Collection::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $collections = Collection::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($collections->count()) {
                foreach ($collections as $key => $collection) {
                    $collection->update([
                        'id' => $collection->id,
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
            $collections = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($collections->count()) {
                return Excel::download(new BrandExport($collections), 'Brands-' . time() . '.xlsx');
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
            $collection = Collection::find($request->id);
            if ($collection) {
                if ($collection->getMedia($request->media)->count()) {
                    $collection->clearMediaCollection($request->media);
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
            $collections = Collection::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($collections->get() as $collection) {
                        if ($collection->getMedia('image')->count()) {
                            $collection->clearMediaCollection('image');
                        }
                    }
                    $collections->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $collections->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $collections->update([ 'status' => 'Inactive']);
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
