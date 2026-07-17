<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Exports\VideoExport;
use App\Imports\VideoImport;
use Excel;

class VideoController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Video";
        $this->pn = "Videos";
        $this->rpn = "videos";
        $this->itm = "video";
        $this->itms = "videos";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $videos = Video::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $videos->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $videos->where('status', $request->status);
        }

        $videos->orderBy('id', 'desc');

        return $videos;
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
            'name' => 'required|string|unique:videos,name,'.$request->id,
        ]);
        try {
            $video = Video::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'tag_line' => $request->tag_line,
                    'position' => $request->position??0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($video->getMedia('image')->count()) {
                    $video->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $video->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $video->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            if ($request->hasFile('video') && $request->file('video')->isValid()) {
                if ($video->getMedia('video')->count()) {
                    $video->clearMediaCollection('video');
                }

                if (env('MEDIA_UPLOAD') == "s3") {
                    $video->addMediaFromRequest('video')->usingFileName(time().'.'.$request->video->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('video', 's3');
                } else {
                    $video->addMediaFromRequest('video')->usingFileName(time().'.'.$request->video->extension())->toMediaCollection('video');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Video $video)
    {
        $data[$this->itm] = $video;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $videos = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($videos->count()) {
                $data[$this->itms] = $videos;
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
            Video::whereNotIn('id', $request->ids)->update(['position' => count($request->ids)+1]);

            $videos = Video::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($videos->count()) {
                foreach ($videos as $key => $video) {
                    $video->update([
                        'id' => $video->id,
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
            $videos = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($videos->count()) {
                return Excel::download(new VideoExport($videos), 'Videos-' . time() . '.xlsx');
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
            Excel::import(new VideoImport(), request()->file('file'));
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
            $video = Video::find($request->id);
            if ($video) {
                if ($video->getMedia($request->media)->count()) {
                    $video->clearMediaCollection($request->media);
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
            $videos = Video::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($videos->get() as $video) {
                        if ($video->getMedia('image')->count()) {
                            $video->clearMediaCollection('image');
                        }
                    }
                    $videos->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $videos->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $videos->update([ 'status' => 'Inactive']);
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
