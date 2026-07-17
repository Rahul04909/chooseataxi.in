<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Attribute;

use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $data['page'] = getPage('Blog');

        $blogs = Blog::query();

        if ($request->search) {
            $blogs->where(DB::raw("CONCAT(name)"), 'like', '%' . trim($request->search) . '%');
        }

        $data['blogs'] = $blogs->where('status', 'Active')->orderBy('id', 'desc')->paginate($request->limit ? $request->limit : config('app.records_limit') + 1)->onEachSide(0);

        if (request()->ajax()) {
            return view('www.blogs.pagination', $data)->render();
        } else {
            return getView('www.blogs.index', $data);
        }
    }



    public function show($slug)
    {
        $blog = Blog::where(['slug' => $slug, 'status' => 'Active'])->first();
        if (empty($blog)) {
            abort(404);
        }
        $data['blog'] = $blog;
        $data['blogs'] =  Blog::where('id', '!=', $blog->id)->orderBy('id', 'desc')->limit(5)->get();

        $data['user'] = auth()->user();

        return getView('www.blogs.show', $data);
    }
}
