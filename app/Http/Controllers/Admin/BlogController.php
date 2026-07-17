<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCollection;
use App\Models\Collection;
use App\Exports\BlogExport;
use App\Imports\BlogImport;
use Excel;
use Carbon\Carbon;

class BlogController extends Controller
{
    public $sn;
    public $pn;
    public $rpn;
    public $itm;
    public $itms;

    public function __construct()
    {
        $this->sn = "Blog";
        $this->pn = "Blogs";
        $this->rpn = "blogs";
        $this->itm = "blog";
        $this->itms = "blogs";
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _getQuery(Request $request)
    {
        $blogs = Blog::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $blogs->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->status)) {
            $blogs->where('status', $request->status);
        }

        $blogs->orderBy('id', 'desc');

        return $blogs;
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
            'name' => 'required|string|unique:blogs,name,' . $request->id,
        ]);
        try {
            $blog = Blog::updateOrCreate(
                ['id' => $request->id],
                [
                    'user_id' => auth()->id(),
                    'name' => $request->name,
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
                if ($blog->getMedia('image')->count()) {
                    $blog->clearMediaCollection('image');
                }

                if (config('app.media_upload') == "s3") {
                    $blog->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->addCustomHeaders(['ACL' => 'public-read'])->toMediaCollection('image', 's3');
                } else {
                    $blog->addMediaFromRequest('image')->usingFileName(time() . '.' . $request->image->extension())->toMediaCollection('image');
                }
            }

            $blog->collections()->syncWithPivotValues($request->collection_ids, ['type' => 'Collection']);

            $blog->tags()->syncWithPivotValues($request->tag_ids, ['type' => 'Tag']);

            $blog->types()->syncWithPivotValues($request->type_ids, ['type' => 'Type']);

            $blog->similarBlogs()->syncWithPivotValues($request->blog_ids, ['type' => 'Similar Blog']);

            return $this->successMessage($this->sn . ' ' . ($request->id ? 'updated' : 'created') . ' successfully.');

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function edit(Blog $blog)
    {
        $data[$this->itm] = $blog;

        $data['collections'] = Collection::whereNull('parent_id')->orderBy('name', 'asc')->get();

        $data['collectionIds'] = $blog->collections()->pluck('option_id')->toArray();
        $data['tagIds'] = $blog->tags()->pluck('option_id')->toArray();
        $data['typeIds'] = $blog->types()->pluck('option_id')->toArray();
        $data['similarBlogIds'] = $blog->similarBlogs()->pluck('option_id')->toArray();

        $data['tnm'] = strtolower($this->sn);
        $data['rnm'] = $this->rpn;
        return view('admin.' . $this->rpn . '.edit', $data);
    }

    public function sorting(Request $request)
    {
        try {
            $blogs = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($blogs->count()) {
                $data[$this->itms] = $blogs;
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
            Blog::whereNotIn('id', $request->ids)->update(['position' => count($request->ids) + 1]);

            $blogs = Blog::whereIn('id', $request->ids)->select('id')->orderByRaw("FIELD(id , " . implode(", ", $request->ids) . ") ASC")->get();

            if ($blogs->count()) {
                foreach ($blogs as $key => $blog) {
                    $blog->update([
                        'id' => $blog->id,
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
            $blogs = $this->_getQuery($request)->orderBy('id', 'desc')->get();

            if($blogs->count()) {
                return Excel::download(new BlogExport($blogs), 'Blogs-' . time() . '.xlsx');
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
            Excel::import(new BlogImport(), request()->file('file'));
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
            $blog = Blog::find($request->id);
            if ($blog) {
                if ($blog->getMedia($request->media)->count()) {
                    $blog->clearMediaCollection($request->media);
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
            $blogs = Blog::whereIn('id', $request->ids);
            switch ($request->action) {
                case 'Delete':
                    foreach ($blogs->get() as $blog) {
                        if ($blog->getMedia('image')->count()) {
                            $blog->clearMediaCollection('image');
                        }
                    }
                    $blogs->forceDelete();
                    return $this->successMessage($this->pn . ' deleted successfully.');
                    break;
                case 'Active':
                    $blogs->update([ 'status' => 'Active']);
                    return $this->successMessage($this->pn . ' Status changed to Active successfully.');
                    break;
                case 'Inactive':
                    $blogs->update([ 'status' => 'Inactive']);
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