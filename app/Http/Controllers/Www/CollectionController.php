<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function _getQuery(Request $request, $id = 0)
    {
        $collections = Collection::query();

        if (!empty($request->search)) {
            $request->search = trim($request->search);
            $collections->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('tag_line', 'like', '%' . $request->search . '%');
            });
        }

        if($id) {
            $collections->select('id', 'name', 'slug')->where('id', '=', $id);
        }

        $collections->where('status', 'Active')->orderBy('position', 'asc');

        return $collections;
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
        ]);

        try {
            $data['page'] = getPage('Categories');

            $data['collections'] = $this->_getQuery($request)->whereNull('parent_id');

            $data['totalRecords'] = $data['collections']->count();

            $data['collections'] = $data['collections']->paginate($request->limit ? $request->limit : config('app.records_limit'));

            if ($request->method() == "POST") {
                return view('www.collections.pagination', $data)->render();
            } else {
                return getView('www.collections.index', $data);
            }
        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function show(Request $request, $slug)
    {
        try {
            $data['collection'] = Collection::where(['slug' => $slug, 'status' => 'Active'])->first();
            if(!$data['collection']) {
                abort('404');
            }

            $id = $data['collection']->id;

            $data['products'] = Product::where(['status' => 'Active'])
             ->whereHas('collections', function ($query) use ($id) {
                 $query->where(['status' => 'Active', 'option_id' => $id]);
             })
             ->orderBy('position', 'asc')
             ->limit(10)
             ->get();

            return getView('www.collections.show', $data);

        } catch(Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
