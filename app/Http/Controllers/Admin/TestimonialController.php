<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Exports\TestimonialExport;
use App\Imports\TestimonialImport;
use Excel;

class TestimonialController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Testimonial";
        $this->pn = "Testimonials";
        $this->rpn = "testimonials";
        $this->itm = "testimonial";
        $this->itms = "testimonials";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $testimonials = Testimonial::query()->where('type', 'Testimonial');

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $testimonials->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $testimonials->where('status', $request->status);
        }

        $testimonials->orderBy('id', 'desc');

        return $testimonials;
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
            'name' => 'required|string|unique:testimonials,name,' . $request->id,
        ]);
        try {
            $testimonial = Testimonial::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'tag_line' => $request->tag_line,
                    'ratings' => $request->ratings ?? 4,
                    'description' => $request->description,
                    'position' => $request->position ?? 0,
                    'type' => 'Testimonial',
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($testimonial->getMedia('image')->count()) {
                    $testimonial->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $testimonial->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $testimonial->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Testimonial $testimonial)
    {
        $data[$this->itm] = $testimonial;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $testimonials = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($testimonials->count()) {
                $data[$this->itms] = $testimonials;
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
            Testimonial::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $testimonials = Testimonial::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($testimonials->count()) {
                foreach ($testimonials as $key => $testimonial) {
                    $testimonial->update([
                        'id' => $testimonial->id,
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
            $testimonials = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($testimonials->count()) {
                return Excel::download(new TestimonialExport($testimonials), 'Testimonials-' . time() . '.xlsx');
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
            Excel::import(new TestimonialImport(), request()->file('file'));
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
            $testimonial = Testimonial::find($request->id);
            if ($testimonial) {
                if ($testimonial->getMedia($request->media)->count()) {
                    $testimonial->clearMediaCollection($request->media);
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
            $testimonials = Testimonial::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($testimonials->get() as $testimonial) {
                        if ($testimonial->getMedia('image')->count()) {
                            $testimonial->clearMediaCollection('image');
                        }
                    }
                    $testimonials->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $testimonials->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $testimonials->update([ 'status' => 'Inactive']);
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