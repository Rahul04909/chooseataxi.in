<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YoutubeVideo;
use App\Exports\YoutubeVideoExport;
use App\Imports\YoutubeVideoImport;
use Excel;

class YoutubeVideoController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Youtube Video";
        $this->pn = "Youtube Videos";
        $this->rpn = "youtube-videos";
        $this->itm = "youtubeVideo";
        $this->itms = "youtubeVideos";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $youtubeVideos = YoutubeVideo::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $youtubeVideos->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $youtubeVideos->where('status', $request->status);
        }

        $youtubeVideos->orderBy('id', 'desc');

        return $youtubeVideos;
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
            'name' => 'required|string|unique:youtube_videos,name,'.$request->id,
            'youtube_link' => 'required|url'
        ]);
        try {
            $youtubeLink = explode("&", str_replace('https://www.youtube.com/watch?v=', 'https://www.youtube.com/embed/', str_replace(
                'https://youtu.be',
                'https://www.youtube.com/embed',
                $request->youtube_link
            )))[0];

            if(!str_contains($youtubeLink, 'https://www.youtube.com/embed')) {
                return $this->error('Please add correct youtube link: '.$request->youtube_link);
            }
            $youtubeVideo = YoutubeVideo::updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => $request->name,
                    'tag_line' => $request->tag_line,
                    'youtube_link' => $youtubeLink,
                    'position' => $request->position??0,
                    'status' => $request->status,
                ]
            );

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                if ($youtubeVideo->getMedia('image')->count()) {
                    $youtubeVideo->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $youtubeVideo->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $youtubeVideo->addMediaFromRequest('image')->usingFileName(time().'.'.$request->image->extension())->toMediaCollection('image');
                }
            }

            return $this->successMessage($this->sn.' '.($request->id ? 'updated' : 'created').' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(YoutubeVideo $youtubeVideo)
    {
        $data[$this->itm] = $youtubeVideo;
        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.'.$this->rpn.'.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $youtubeVideos = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($youtubeVideos->count()) {
                $data[$this->itms] = $youtubeVideos;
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
            YoutubeVideo::whereNotIn('id', $request->ids)->update(['position' => count($request->ids)+1]);

            $youtubeVideos = YoutubeVideo::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , ".implode(", ", $request->ids).") ASC")->get();

            if ($youtubeVideos->count()) {
                foreach ($youtubeVideos as $key => $youtubeVideo) {
                    $youtubeVideo->update([
                        'id' => $youtubeVideo->id,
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
            $youtubeVideos = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($youtubeVideos->count()) {
                return Excel::download(new YoutubeVideoExport($youtubeVideos), 'YoutubeVideos-' . time() . '.xlsx');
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
            Excel::import(new YoutubeVideoImport(), request()->file('file'));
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
            $youtubeVideo = YoutubeVideo::find($request->id);
            if ($youtubeVideo) {
                if ($youtubeVideo->getMedia($request->media)->count()) {
                    $youtubeVideo->clearMediaCollection($request->media);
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
            $youtubeVideos = YoutubeVideo::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($youtubeVideos->get() as $youtubeVideo) {
                        if ($youtubeVideo->getMedia('image')->count()) {
                            $youtubeVideo->clearMediaCollection('image');
                        }
                    }
                    $youtubeVideos->forceDelete();
                    return $this->successMessage($this->pn.' deleted successfully.');
                    break;
                case 'Active':
                    $youtubeVideos->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn.' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $youtubeVideos->update([ 'status' => 'Inactive']);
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
